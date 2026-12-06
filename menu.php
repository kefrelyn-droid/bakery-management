<?php
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {   // works without JavaScript too
    csrf_check();
    [$ok, $msg] = add_to_cart($db, (int)($_POST['product_id'] ?? 0), (int)($_POST['qty'] ?? 1));
    set_flash($msg, $ok ? 'ok' : 'err'); redirect('menu.php');
}
$title = 'Our Bakes';
$res = $db->query("SELECT p.*, c.category_name FROM products p JOIN categories c USING(category_id)
                   WHERE p.is_active=1 ORDER BY c.category_name, p.product_name");
$groups = [];
while ($p = $res->fetch_assoc()) $groups[$p['category_name']][] = $p;
require 'header.php'; ?>
<h1>Our Bakes</h1>
<?php if (!$groups) echo '<p>Nothing on the shelves yet — check back soon!</p>'; ?>
<?php foreach ($groups as $cat => $products): ?>
<section>
  <h2 class="cat"><?= category_emoji($cat) ?> <?= e($cat) ?></h2>
  <div class="grid">
  <?php foreach ($products as $p): $stock = (int)$p['stock_qty']; ?>
    <article class="card">
      <div class="ico" aria-hidden="true"><?= category_emoji($cat) ?></div>
      <h3><?= e($p['product_name']) ?></h3>
      <div class="price"><?= peso($p['price']) ?></div>
      <p class="muted"><?= $stock > 0 ? $stock . ' left today' : 'Sold out' ?></p>
      <?php if ($stock > 0): ?>
      <form method="post" action="menu.php" class="add" data-add>
        <?= csrf_field() ?>
        <input type="hidden" name="product_id" value="<?= (int)$p['product_id'] ?>">
        <label class="sr" for="q<?= (int)$p['product_id'] ?>">Quantity of <?= e($p['product_name']) ?></label>
        <input id="q<?= (int)$p['product_id'] ?>" type="number" name="qty" value="1" min="1" max="<?= $stock ?>">
        <button>Add</button>
      </form>
      <?php endif; ?>
    </article>
  <?php endforeach; ?>
  </div>
</section>
<?php endforeach; require 'footer.php'; ?>
