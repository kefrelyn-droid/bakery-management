<?php
require_once 'config.php';
if (is_logged_in()) redirect(is_staff() ? 'staff.php' : 'menu.php');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $un = trim((string)($_POST['username'] ?? '')); $pw = (string)($_POST['password'] ?? '');
    $s = $db->prepare('SELECT * FROM users WHERE username=?');
    $s->bind_param('s', $un); $s->execute();
    $u = $s->get_result()->fetch_assoc();
    // bcrypt for new accounts, SHA-256 for the sample demo accounts
    $bcrypt = $u && str_starts_with($u['password'], '$2y$');
    $ok = $u && ($bcrypt ? password_verify($pw, $u['password'])
                         : hash_equals($u['password'], hash('sha256', $pw)));
    if ($ok) {
        if (!$bcrypt) {   // upgrade old SHA-256 password to bcrypt
            $h = password_hash($pw, PASSWORD_DEFAULT);
            $up = $db->prepare('UPDATE users SET password=? WHERE user_id=?');
            $up->bind_param('si', $h, $u['user_id']); $up->execute();
        }
        session_regenerate_id(true); unset($u['password']); $_SESSION['user'] = $u;
        redirect(in_array($u['role'], ['admin','staff'], true) ? 'staff.php' : 'menu.php');
    }
    $err = 'Invalid username or password.';
}
$title = 'Log in'; require 'header.php'; ?>
<h1>Log in</h1>
<?php if (isset($_GET['need'])) echo '<div class="msg">Please log in to place your order.</div>';
if ($err) echo '<div class="msg err" role="alert">' . e($err) . '</div>'; ?>
<form method="post" class="form card"><?= csrf_field() ?>
  <label for="username">Username</label><input id="username" name="username" autocomplete="username" required autofocus>
  <label for="password">Password</label><input id="password" type="password" name="password" autocomplete="current-password" required>
  <p><button>Log in</button></p><p class="muted">No account? <a href="signup.php">Sign up</a></p>
</form>
<?php require 'footer.php'; ?>
