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
    $fullName = sanitize_string($_POST['full_name'] ?? '', 120);
    $email = sanitize_email($_POST['email'] ?? '');
    $phone = sanitize_string($_POST['phone'] ?? '', 40);
    $password = (string) ($_POST['password'] ?? '');
    $returnTo = safe_redirect_path($_POST['return'] ?? '') ?: $returnTo;

    if ($fullName === '') {
        $errors[] = 'Full name is required.';
    }
    if (!is_valid_email($email)) {
        $errors[] = 'Valid email is required.';
    }
    if ($phone === '') {
        $errors[] = 'Phone number is required.';
    }
    if (mb_strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }

    if (!$errors) {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = db()->prepare('INSERT INTO users (full_name, email, phone, password_hash) VALUES (?,?,?,?)');
            $stmt->execute([$fullName, $email, $phone, $hash]);
            set_flash('success', 'Account created. You can sign in now.');
            $loginUrl = site_url('login.php');
            if ($returnTo !== '') {
                $loginUrl .= '?return=' . rawurlencode($returnTo);
            }
            header('Location: ' . $loginUrl);
            exit;
        } catch (PDOException $e) {
            if ((int) $e->errorInfo[1] === 1062) {
                $errors[] = 'That email is already registered.';
            } elseif (str_contains($e->getMessage(), '2002') || str_contains($e->getMessage(), '1045') || str_contains($e->getMessage(), '1049')) {
                $errors[] = 'Database connection failed. Check includes/config.php and import database.sql.';
            } else {
                $errors[] = 'Registration failed. Please try again later.';
            }
        }
    }
}

$pageTitle = 'Register — NovaWeb Studios';
$navActive = '';
require_once __DIR__ . '/includes/header.php';
?>

<section class="shell">
  <div class="container shell--narrow">
    <div class="glass-card form-card reveal">
      <p class="section__eyebrow">Client area</p>
      <h1 class="section__title" style="font-size:1.75rem;">Create your account</h1>
      <p class="card__text">Track requests, edit pending briefs, and collaborate with our team.</p>

      <?php if ($errors): ?>
        <div class="alert alert--error" role="alert">
          <?php foreach ($errors as $err): ?>
            <div><?= e($err) ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form class="stack" method="post" action="<?= e(site_url('register.php')) ?>" autocomplete="on" novalidate>
        <?php if ($returnTo !== ''): ?>
          <input type="hidden" name="return" value="<?= e($returnTo) ?>">
        <?php endif; ?>
        <div class="field">
          <label for="full_name">Full name *</label>
          <input class="input" id="full_name" name="full_name" type="text" required maxlength="120" value="<?= e(sanitize_string($_POST['full_name'] ?? '', 120)) ?>">
        </div>
        <div class="field">
          <label for="email">Email *</label>
          <input class="input" id="email" name="email" type="email" required maxlength="190" value="<?= e(sanitize_email($_POST['email'] ?? '')) ?>">
        </div>
        <div class="field">
          <label for="phone">Phone number *</label>
          <input class="input" id="phone" name="phone" type="tel" required maxlength="40" value="<?= e(sanitize_string($_POST['phone'] ?? '', 40)) ?>">
        </div>
        <div class="field">
          <label for="password">Password *</label>
          <input class="input" id="password" name="password" type="password" required minlength="8" autocomplete="new-password">
        </div>
        <button class="btn btn--primary" type="submit">Register</button>
        <p class="muted" style="margin:0;font-size:.9rem;">Already have an account? <a href="<?= e(asset('login.php')) ?><?= $returnTo !== '' ? '?return=' . rawurlencode($returnTo) : '' ?>">Login</a></p>
      </form>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
