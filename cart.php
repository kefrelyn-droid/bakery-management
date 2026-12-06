<?php
require_once 'config.php';
class StockException extends Exception {}
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (($_POST['action'] ?? '') === 'remove') {
        unset($_SESSION['cart'][(int)($_POST['product_id'] ?? 0)]); redirect('cart.php');
    }
}
$cart = $_SESSION['cart'] ?? [];
$items = []; $total = 0;
if ($cart) {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $r = $db->query("SELECT * FROM products WHERE product_id IN ($ids) AND is_active=1");
    while ($p = $r->fetch_assoc()) {
        $p['qty'] = (int)$cart[$p['product_id']]; $p['sub'] = $p['qty'] * $p['price'];
        $total += $p['sub']; $items[] = $p;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'checkout' && $items) {
    if (!is_logged_in()) redirect('login.php?need=1');
    $db->begin_transaction();
    try {
        foreach ($items as $it) {   // lock rows + check stock
            $s = $db->prepare('SELECT stock_qty FROM products WHERE product_id=? FOR UPDATE');
            $s->bind_param('i', $it['product_id']); $s->execute();
            if ((int)$s->get_result()->fetch_row()[0] < $it['qty'])
                throw new StockException('Not enough stock for ' . $it['product_name'] . '.');
        }
        $uid = (int)$_SESSION['user']['user_id']; $name = $_SESSION['user']['full_name'];
        $o = $db->prepare('INSERT INTO orders (user_id, customer_name, total_amount) VALUES (?,?,?)');
        $o->bind_param('isd', $uid, $name, $total); $o->execute(); $oid = $db->insert_id;
        $i = $db->prepare('INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?,?,?,?)');
        $u = $db->prepare('UPDATE products SET stock_qty = stock_qty - ? WHERE product_id=?');
        foreach ($items as $it) {
            $i->bind_param('iiid', $oid, $it['product_id'], $it['qty'], $it['price']); $i->execute();
            $u->bind_param('ii', $it['qty'], $it['product_id']); $u->execute();
        }
        $db->commit(); $_SESSION['cart'] = [];
        set_flash("Order #$oid placed! Please pay at pickup."); redirect('cart.php');
    } catch (StockException $ex) { $db->rollback(); $err = $ex->getMessage();
    } catch (Throwable $ex) { $db->rollback(); throw $ex; }
}
$title = 'Basket'; require 'header.php'; ?>
<h1>Your basket</h1>
<?php if ($err) echo '<div class="msg err" role="alert">' . e($err) . '</div>'; ?>
<?php if (!$items): ?><p>Your basket is empty. <a href="menu.php">Browse the menu</a>.</p>
<?php else: ?>
<div class="table-wrap"><table>
<tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr>
<?php foreach ($items as $it): ?>
<tr><td><?= e($it['product_name']) ?></td><td><?= peso($it['price']) ?></td><td><?= $it['qty'] ?></td>
<td><?= peso($it['sub']) ?></td>
<td><form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="action" value="remove">
<input type="hidden" name="product_id" value="<?= (int)$it['product_id'] ?>"><button class="small alt">Remove</button></form></td></tr>
<?php endforeach; ?>
<tr><th colspan="3">Total</th><th colspan="2"><?= peso($total) ?></th></tr></table></div>
<form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="checkout"><button>Place order</button></form>
<?php endif; require 'footer.php'; ?>
