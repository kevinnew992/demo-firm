<?php
declare(strict_types=1);
/** @var string $pageTitle */
/** @var string $navActive */
$pageTitle = $pageTitle ?? 'Admin — NovaWeb Studios';
$navActive = $navActive ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?></title>
  <?php require __DIR__ . '/../../includes/fonts_head.php'; ?>
  <link rel="stylesheet" href="<?= htmlspecialchars(asset('css/style.css'), ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>">
</head>
<body class="admin-body">
  <div class="toast-host" id="toastHost" aria-live="polite"></div>
  <button type="button" class="back-top" id="backTop" aria-label="Back to top">↑</button>
  <div class="admin-shell">
    <aside class="admin-sidebar">
      <div class="admin-brand">NovaWeb <span style="color:var(--cyan)">Admin</span></div>
      <nav class="admin-nav" aria-label="Admin">
        <a class="<?= $navActive === 'dash' ? 'is-active' : '' ?>" href="<?= htmlspecialchars(asset('admin/dashboard.php'), ENT_QUOTES, 'UTF-8') ?>">Dashboard</a>
        <a class="<?= $navActive === 'req' ? 'is-active' : '' ?>" href="<?= htmlspecialchars(asset('admin/requests.php'), ENT_QUOTES, 'UTF-8') ?>">Requests</a>
        <a class="<?= $navActive === 'users' ? 'is-active' : '' ?>" href="<?= htmlspecialchars(asset('admin/users.php'), ENT_QUOTES, 'UTF-8') ?>">Clients</a>
        <a href="<?= htmlspecialchars(asset('index.html'), ENT_QUOTES, 'UTF-8') ?>">View site</a>
      </nav>
      <a class="btn btn--ghost btn--sm" href="<?= htmlspecialchars(asset('admin/logout.php'), ENT_QUOTES, 'UTF-8') ?>">Logout</a>
    </aside>
    <div class="admin-main">
