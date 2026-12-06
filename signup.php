<?php
require_once 'config.php';
if (is_logged_in()) redirect('menu.php');
$err = ''; $n = $un = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $n = trim((string)($_POST['full_name'] ?? '')); $un = trim((string)($_POST['username'] ?? '')); $pw = (string)($_POST['password'] ?? '');
    if ($n === '' || mb_strlen($n) > 100) $err = 'Please enter your full name.';
    elseif (!preg_match('/^[A-Za-z0-9_.-]{3,30}$/', $un)) $err = 'Username: 3–30 letters, numbers, dot, dash or underscore.';
    elseif (strlen($pw) < 6 || strlen($pw) > 72) $err = 'Password must be 6–72 characters.';
    else {
        $c = $db->prepare('SELECT 1 FROM users WHERE username=?'); $c->bind_param('s', $un); $c->execute();
        if ($c->get_result()->num_rows) $err = 'That username is already taken.';
        else {
            $h = password_hash($pw, PASSWORD_DEFAULT);
            $s = $db->prepare("INSERT INTO users (full_name, username, password, role) VALUES (?,?,?,'customer')");
            $s->bind_param('sss', $n, $un, $h);
            try { $s->execute(); }
            catch (mysqli_sql_exception $ex) {
                if ($ex->getCode() !== 1062) throw $ex;   // 1062 = duplicate username
                $err = 'That username is already taken.';
            }
            if (!$err) {   // log the new customer straight in
                session_regenerate_id(true);
                $_SESSION['user'] = ['user_id'=>$db->insert_id,'full_name'=>$n,'username'=>$un,'role'=>'customer'];
                set_flash("Welcome, $n! 🎉"); redirect('menu.php');
            }
        }
    }
}
$title = 'Join us'; require 'header.php'; ?>
<h1>Join us</h1>
<?php if ($err) echo '<div class="msg err" role="alert">' . e($err) . '</div>'; ?>
<form method="post" class="form card"><?= csrf_field() ?>
  <label for="full_name">Full name</label><input id="full_name" name="full_name" value="<?= e($n) ?>" autocomplete="name" required>
  <label for="username">Username</label><input id="username" name="username" value="<?= e($un) ?>" autocomplete="username" required>
  <label for="password">Password <span class="muted">(6+ characters)</span></label><input id="password" type="password" name="password" autocomplete="new-password" minlength="6" required>
  <p><button>Create account</button></p>
</form>
<?php require 'footer.php'; ?>
