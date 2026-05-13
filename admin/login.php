<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

if (current_admin()) {
    header('Location: ' . site_url('admin/dashboard.php'));
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize_string($_POST['username'] ?? '', 64);
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $errors[] = 'Username and password are required.';
    } else {
        try {
            $stmt = db()->prepare('SELECT id, username, email, password_hash FROM admins WHERE username = ? LIMIT 1');
            $stmt->execute([$username]);
            $row = $stmt->fetch();
            if ($row && password_verify($password, $row['password_hash'])) {
                if (password_needs_rehash($row['password_hash'], PASSWORD_DEFAULT)) {
                    $nh = password_hash($password, PASSWORD_DEFAULT);
                    db()->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')->execute([$nh, $row['id']]);
                }
                login_admin($row);
                header('Location: ' . site_url('admin/dashboard.php'));
                exit;
            }
            $errors[] = 'Invalid credentials.';
        } catch (PDOException $e) {
            $errors[] = 'Cannot reach database. Start MySQL and import database.sql (admins table).';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — NovaWeb Studios</title>
  <?php require __DIR__ . '/../includes/fonts_head.php'; ?>
  <link rel="stylesheet" href="<?= htmlspecialchars(asset('css/style.css'), ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>">
  <style>
    /* Admin login must work even if main.css is slow/blocked (e.g. Simple Browser) */
    body { margin: 0; background: #050a14; color: #e8f0ff; font-family: system-ui, sans-serif; min-height: 100vh; }
  </style>
</head>
<body>
  <div class="bg-grid" aria-hidden="true"></div>
  <div class="bg-glow bg-glow--1" aria-hidden="true"></div>
  <div class="bg-glow bg-glow--2" aria-hidden="true"></div>

  <section class="shell" style="min-height:100vh;display:grid;place-items:center;padding:2rem 0;">
    <div class="container shell--narrow">
      <div class="glass-card form-card">
        <p class="section__eyebrow">Secure area</p>
        <h1 class="section__title" style="font-size:1.65rem;">Admin login</h1>
        <p class="card__text">Default credentials after import: <code>admin</code> / <code>admin123</code> — change immediately.</p>
        <?php if ($errors): ?>
          <div class="alert alert--error" role="alert"><?= htmlspecialchars(implode(' ', $errors), ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></div>
        <?php endif; ?>
        <form class="stack" method="post" action="<?= htmlspecialchars(site_url('admin/login.php'), ENT_QUOTES, 'UTF-8') ?>" autocomplete="on">
          <div class="field">
            <label for="username">Username</label>
            <input class="input" id="username" name="username" required maxlength="64" value="<?= htmlspecialchars(sanitize_string($_POST['username'] ?? '', 64), ENT_QUOTES, 'UTF-8') ?>">
          </div>
          <div class="field">
            <label for="password">Password</label>
            <input class="input" id="password" name="password" type="password" required autocomplete="current-password">
          </div>
          <button class="btn btn--primary" type="submit">Enter panel</button>
        </form>
      </div>
    </div>
  </section>
  <div class="toast-host" id="toastHost" aria-live="polite"></div>
  <script src="<?= htmlspecialchars(asset('js/main.js'), ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>" defer></script>
</body>
</html>
