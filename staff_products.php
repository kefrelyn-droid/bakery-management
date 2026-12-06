<?php
require_once 'config.php';
require_staff();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $price = (float)($_POST['price'] ?? 0); $stock = (int)($_POST['stock'] ?? 0);
    if ($price < 0 || $stock < 0) { set_flash('Price and stock cannot be negative.', 'err'); redirect('staff_products.php'); }
    if (($_POST['action'] ?? '') === 'add') {
        $name = trim((string)($_POST['name'] ?? '')); $cat = (int)($_POST['category_id'] ?? 0);
        if ($name === '' || mb_strlen($name) > 100) set_flash('Enter a product name (max 100 characters).', 'err');
        else {
            $s = $db->prepare('INSERT INTO products (category_id, product_name, price, stock_qty) VALUES (?,?,?,?)');
            $s->bind_param('isdi', $cat, $name, $price, $stock); $s->execute();
            set_flash('Product added.');
        }
    } else {
        $act = isset($_POST['active']) ? 1 : 0; $pid = (int)($_POST['product_id'] ?? 0);
        $s = $db->prepare('UPDATE products SET price=?, stock_qty=?, is_active=? WHERE product_id=?');
        $s->bind_param('diii', $price, $stock, $act, $pid); $s->execute();
        set_flash('Product saved.');
    }
    redirect('staff_products.php');
}
$title = 'Products'; require 'header.php'; ?>
<h1>Manage products</h1>
<form method="post" class="card row"><?= csrf_field() ?><input type="hidden" name="action" value="add">
  <h3>Add a product</h3>
  <input name="name" placeholder="Product name" aria-label="Product name" maxlength="100" required>
  <select name="category_id" aria-label="Category"><?php $c = $db->query('SELECT * FROM categories ORDER BY category_name');
    while ($x = $c->fetch_assoc()) echo '<option value="'.(int)$x['category_id'].'">'.e($x['category_name']).'</option>'; ?></select>
  <input type="number" step="0.01" min="0" name="price" placeholder="Price" aria-label="Price" required style="width:110px">
  <input type="number" min="0" name="stock" placeholder="Stock" aria-label="Stock" required style="width:90px">
  <button>Add</button>
</form>
<div class="table-wrap"><table>
<tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Shown</th><th></th></tr>
<?php $r = $db->query('SELECT p.*, c.category_name FROM products p JOIN categories c USING(category_id) ORDER BY c.category_name, p.product_name');
while ($p = $r->fetch_assoc()): $f = 'f' . (int)$p['product_id']; ?>
<tr>
<td><?= e($p['product_name']) ?></td><td><?= e($p['category_name']) ?></td>
<td><input form="<?= $f ?>" type="number" step="0.01" min="0" name="price" value="<?= e($p['price']) ?>" aria-label="Price" style="width:100px"></td>
<td><input form="<?= $f ?>" type="number" min="0" name="stock" value="<?= (int)$p['stock_qty'] ?>" aria-label="Stock"></td>
<td><input form="<?= $f ?>" type="checkbox" name="active" aria-label="Shown on menu" <?= $p['is_active'] ? 'checked' : '' ?>></td>
<td><form id="<?= $f ?>" method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="action" value="update">
<input type="hidden" name="product_id" value="<?= (int)$p['product_id'] ?>"><button class="small">Save</button></form></td>
</tr>
<?php endwhile; ?></table></div>
<?php require 'footer.php'; ?>
