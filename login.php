<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (current_user()) {
    header('Location: ' . site_url('dashboard.php'));
    exit;
}

$returnTo = safe_redirect_path($_GET['return'] ?? '');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_email($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $returnTo = safe_redirect_path($_POST['return'] ?? '') ?: $returnTo;

    if (!is_valid_email($email)) {
        $errors[] = 'Valid email is required.';
    }
    if ($password === '') {
        $errors[] = 'Password is required.';
    }

    if (!$errors) {
        try {
            $stmt = db()->prepare('SELECT id, full_name, email, phone, password_hash FROM users WHERE email = ? LIMIT 1');
            $stmt->execute([$email]);
            $row = $stmt->fetch();
            if ($row && password_verify($password, $row['password_hash'])) {
                if (password_needs_rehash($row['password_hash'], PASSWORD_DEFAULT)) {
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    $up = db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
                    $up->execute([$newHash, $row['id']]);
                }
                login_user($row);
                set_flash('success', 'Welcome back, ' . $row['full_name'] . '!');
                $dest = $returnTo !== '' ? site_url($returnTo) : site_url('dashboard.php');
                header('Location: ' . $dest);
                exit;
            }
            $errors[] = 'Invalid email or password.';
        } catch (PDOException $e) {
            $errors[] = 'Unable to connect to the database. Check includes/config.php and that MySQL is running.';
        }
    }
}

$pageTitle = 'Login — NovaWeb Studios';
$navActive = '';
require_once __DIR__ . '/includes/header.php';
?>

<section class="shell">
  <div class="container shell--narrow">
    <div class="glass-card form-card reveal">
      <p class="section__eyebrow">Client area</p>
      <h1 class="section__title" style="font-size:1.75rem;">Sign in</h1>
      <p class="card__text">Login to submit website requests and track progress.</p>

      <?php if ($errors): ?>
        <div class="alert alert--error" role="alert">
          <?php foreach ($errors as $err): ?>
            <div><?= e($err) ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form class="stack" method="post" action="<?= e(site_url('login.php')) ?>" autocomplete="on">
        <?php if ($returnTo !== ''): ?>
          <input type="hidden" name="return" value="<?= e($returnTo) ?>">
        <?php endif; ?>
        <div class="field">
          <label for="email">Email *</label>
          <input class="input" id="email" name="email" type="email" required maxlength="190" value="<?= e(sanitize_email($_POST['email'] ?? '')) ?>" autocomplete="username">
        </div>
        <div class="field">
          <label for="password">Password *</label>
          <input class="input" id="password" name="password" type="password" required autocomplete="current-password">
        </div>
        <button class="btn btn--primary" type="submit">Login</button>
        <p class="muted" style="margin:0;font-size:.9rem;">New here? <a href="<?= e(asset('register.php')) ?><?= $returnTo !== '' ? '?return=' . rawurlencode($returnTo) : '' ?>">Create an account</a></p>
        <p class="muted" style="margin:0;font-size:.85rem;">Want to start a project? <a href="<?= e(asset('request-project.php')) ?>">Go to request form</a> (login required).</p>
      </form>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
