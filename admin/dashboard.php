<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/init.php';

$pdo = db();
$totalReq = (int) $pdo->query('SELECT COUNT(*) FROM project_requests')->fetchColumn();
$pending = (int) $pdo->query("SELECT COUNT(*) FROM project_requests WHERE status = 'Pending'")->fetchColumn();
$clients = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$messages = (int) $pdo->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn();

$pageTitle = 'Admin Dashboard — NovaWeb Studios';
$navActive = 'dash';
require_once __DIR__ . '/inc/layout_start.php';
?>

<div class="admin-top">
  <div>
    <p class="section__eyebrow" style="margin:0;">Signed in as</p>
    <h1 style="margin:0;font-family:var(--display);font-size:1.5rem;"><?= htmlspecialchars($admin['username'], ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></h1>
  </div>
  <a class="btn btn--primary btn--sm" href="<?= htmlspecialchars(asset('admin/requests.php'), ENT_QUOTES, 'UTF-8') ?>">View requests</a>
</div>

<div class="stat-cards">
  <div class="stat-card">
    <div class="stat-card__label">Total requests</div>
    <div class="stat-card__value"><?= $totalReq ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-card__label">Pending review</div>
    <div class="stat-card__value"><?= $pending ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-card__label">Registered clients</div>
    <div class="stat-card__value"><?= $clients ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-card__label">Contact messages</div>
    <div class="stat-card__value"><?= $messages ?></div>
  </div>
</div>

<div class="glass-card">
  <h2 class="section__title" style="font-size:1.25rem;">Quick actions</h2>
  <p class="card__text">Review new briefs, update statuses, and reach clients directly from the Requests area.</p>
  <div class="inline-actions" style="margin-top:1rem;">
    <a class="btn btn--primary" href="<?= htmlspecialchars(asset('admin/requests.php'), ENT_QUOTES, 'UTF-8') ?>">Manage requests</a>
    <a class="btn btn--ghost" href="<?= htmlspecialchars(asset('admin/users.php'), ENT_QUOTES, 'UTF-8') ?>">Browse clients</a>
  </div>
</div>

<?php require_once __DIR__ . '/inc/layout_end.php'; ?>
