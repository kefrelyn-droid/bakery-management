<?php require_once 'config.php';
$page = basename($_SERVER['SCRIPT_NAME']);
$nav = function ($href, $label, $class = '') use ($page) {
    $cur = $page === $href ? ' aria-current="page"' : '';
    return '<a href="' . $href . '"' . ($class ? ' class="' . $class . '"' : '') . $cur . '>' . $label . '</a>';
}; ?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="<?= e($SITE) ?> — order fresh bread, cakes and pastries online.">
<title><?= e($title ?? 'Home') ?> · <?= e($SITE) ?></title>
<link rel="stylesheet" href="style.css">
<script src="assets/app.js" defer></script>
</head><body>
<a class="skip" href="#main">Skip to content</a>
<header class="top">
  <a class="logo" href="index.php"><span aria-hidden="true">🥖</span> <?= e($SITE) ?></a>
  <p class="tag">Baked fresh · Ordered online</p>
  <nav class="pills" aria-label="Main">
    <?= $nav('index.php', 'Home') ?>
    <?= $nav('menu.php', 'Our Bakes') ?>
    <?= $nav('cart.php', '🧺 Basket <b data-cart-count>' . cart_count() . '</b>') ?>
    <?php if (is_staff()) echo $nav('staff.php', 'Dashboard') . $nav('staff_products.php', 'Products'); ?>
    <?php if (is_logged_in()): ?>
      <form method="post" action="logout.php" class="inline"><?= csrf_field() ?><button class="pill-btn">Log out</button></form>
    <?php else: ?>
      <?= $nav('login.php', 'Log in') ?><?= $nav('signup.php', 'Join us', 'hot') ?>
    <?php endif; ?>
  </nav>
</header>
<main id="main">
<?php if ($f = take_flash()): ?><div class="msg <?= $f[1] === 'ok' ? 'ok' : 'err' ?>" role="status"><?= e($f[0]) ?></div><?php endif; ?>
