</main>
<footer>
  <p>🍞 <b><?= e($SITE) ?></b> — a Bakery Management System student project. Classroom prototype; no real orders or payments.</p>
  <?php if (!is_logged_in()): ?><a href="login.php">Staff &amp; admin sign-in</a><?php endif; ?>
</footer>
</body></html>
