<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_user_login();

$user = current_user();
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = db()->prepare('SELECT * FROM project_requests WHERE id = ? AND user_id = ? LIMIT 1');
$stmt->execute([$id, $user['id']]);
$row = $stmt->fetch();

if (!$row || $row['status'] !== 'Pending') {
    set_flash('error', 'That request cannot be edited.');
    header('Location: ' . site_url('dashboard.php'));
    exit;
}

$types = ['Business', 'Portfolio', 'E-Commerce', 'Blog', 'SaaS', 'Custom'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = sanitize_string($_POST['full_name'] ?? '', 120);
    $email = sanitize_email($_POST['email'] ?? '');
    $phone = sanitize_string($_POST['phone'] ?? '', 40);
    $company = sanitize_string($_POST['company_name'] ?? '', 160);
    $websiteName = sanitize_string($_POST['website_name'] ?? '', 160);
    $websiteType = sanitize_string($_POST['website_type'] ?? '', 40);
    $description = sanitize_string($_POST['description'] ?? '', 8000);
    $colorTheme = sanitize_string($_POST['color_theme'] ?? '', 120);
    $features = sanitize_string($_POST['features_needed'] ?? '', 8000);
    $budget = sanitize_string($_POST['budget_range'] ?? '', 80);
    $deadlineRaw = sanitize_string($_POST['deadline'] ?? '', 20);
    $notes = sanitize_string($_POST['additional_notes'] ?? '', 8000);

    if ($fullName === '') {
        $errors[] = 'Full name is required.';
    }
    if (!is_valid_email($email)) {
        $errors[] = 'Valid email is required.';
    }
    if ($phone === '') {
        $errors[] = 'Phone number is required.';
    }
    if ($websiteName === '') {
        $errors[] = 'Desired website name is required.';
    }
    if (!in_array($websiteType, $types, true)) {
        $errors[] = 'Please select a valid website type.';
    }
    if ($description === '') {
        $errors[] = 'Website description is required.';
    }

    $deadline = null;
    if ($deadlineRaw !== '') {
        $dt = DateTime::createFromFormat('Y-m-d', $deadlineRaw);
        if (!$dt || $dt->format('Y-m-d') !== $deadlineRaw) {
            $errors[] = 'Deadline must be a valid date.';
        } else {
            $deadline = $deadlineRaw;
        }
    }

    if (!$errors) {
        $upd = db()->prepare(
            'UPDATE project_requests SET full_name=?, email=?, phone=?, company_name=?, website_name=?, website_type=?, description=?, color_theme=?, features_needed=?, budget_range=?, deadline=?, additional_notes=? WHERE id=? AND user_id=? AND status=?'
        );
        $upd->execute([
            $fullName,
            $email,
            $phone,
            $company,
            $websiteName,
            $websiteType,
            $description,
            $colorTheme,
            $features,
            $budget,
            $deadline,
            $notes,
            $id,
            $user['id'],
            'Pending',
        ]);
        set_flash('success', 'Request updated successfully.');
        header('Location: ' . site_url('dashboard.php'));
        exit;
    }
}

$pageTitle = 'Edit request — NovaWeb Studios';
$navActive = 'dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<section class="shell">
  <div class="container">
    <div class="section__head reveal">
      <p class="section__eyebrow">Edit brief</p>
      <h1 class="section__title">Update pending request</h1>
      <p class="section__lead">Only <strong>Pending</strong> requests can be edited. Once we begin review, your brief locks for integrity.</p>
    </div>

    <div class="glass-card form-card reveal">
      <?php if ($errors): ?>
        <div class="alert alert--error" role="alert">
          <?php foreach ($errors as $err): ?>
            <div><?= e($err) ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form class="stack" method="post" action="" autocomplete="on">
        <div class="form-grid form-grid--2">
          <div class="field">
            <label for="full_name">Full name *</label>
            <input class="input" id="full_name" name="full_name" required maxlength="120" value="<?= e(sanitize_string($_POST['full_name'] ?? $row['full_name'], 120)) ?>">
          </div>
          <div class="field">
            <label for="email">Email *</label>
            <input class="input" id="email" name="email" type="email" required maxlength="190" value="<?= e(sanitize_email($_POST['email'] ?? $row['email'])) ?>">
          </div>
        </div>
        <div class="form-grid form-grid--2">
          <div class="field">
            <label for="phone">Phone number *</label>
            <input class="input" id="phone" name="phone" type="tel" required maxlength="40" value="<?= e(sanitize_string($_POST['phone'] ?? $row['phone'], 40)) ?>">
          </div>
          <div class="field">
            <label for="company_name">Company name</label>
            <input class="input" id="company_name" name="company_name" maxlength="160" value="<?= e(sanitize_string($_POST['company_name'] ?? $row['company_name'], 160)) ?>">
          </div>
        </div>
        <div class="form-grid form-grid--2">
          <div class="field">
            <label for="website_name">Desired website name *</label>
            <input class="input" id="website_name" name="website_name" required maxlength="160" value="<?= e(sanitize_string($_POST['website_name'] ?? $row['website_name'], 160)) ?>">
          </div>
          <div class="field">
            <label for="website_type">Website type *</label>
            <select class="select" id="website_type" name="website_type" required>
              <option value="">Select…</option>
              <?php foreach ($types as $t): ?>
                <?php $sel = (sanitize_string($_POST['website_type'] ?? $row['website_type'], 40) === $t) ? 'selected' : ''; ?>
                <option value="<?= e($t) ?>" <?= $sel ?>><?= e($t) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="field">
          <label for="description">Website description *</label>
          <textarea class="textarea" id="description" name="description" required maxlength="8000"><?= e(sanitize_string($_POST['description'] ?? $row['description'], 8000)) ?></textarea>
        </div>
        <div class="form-grid form-grid--2">
          <div class="field">
            <label for="color_theme">Preferred color theme</label>
            <input class="input" id="color_theme" name="color_theme" maxlength="120" value="<?= e(sanitize_string($_POST['color_theme'] ?? $row['color_theme'], 120)) ?>">
          </div>
          <div class="field">
            <label for="budget_range">Budget range</label>
            <input class="input" id="budget_range" name="budget_range" maxlength="80" value="<?= e(sanitize_string($_POST['budget_range'] ?? $row['budget_range'], 80)) ?>">
          </div>
        </div>
        <div class="field">
          <label for="features_needed">Features needed</label>
          <textarea class="textarea" id="features_needed" name="features_needed" maxlength="8000"><?= e(sanitize_string($_POST['features_needed'] ?? $row['features_needed'], 8000)) ?></textarea>
        </div>
        <div class="field">
          <label for="deadline">Deadline</label>
          <?php $dl = sanitize_string($_POST['deadline'] ?? ($row['deadline'] ?? ''), 20); ?>
          <input class="input" id="deadline" name="deadline" type="date" value="<?= e($dl) ?>">
        </div>
        <div class="field">
          <label for="additional_notes">Additional notes</label>
          <textarea class="textarea" id="additional_notes" name="additional_notes" maxlength="8000"><?= e(sanitize_string($_POST['additional_notes'] ?? (string) $row['additional_notes'], 8000)) ?></textarea>
        </div>
        <div class="inline-actions">
          <button class="btn btn--primary" type="submit">Save changes</button>
          <a class="btn btn--ghost" href="<?= e(asset('dashboard.php')) ?>">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
