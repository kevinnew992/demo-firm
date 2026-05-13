<?php
declare(strict_types=1);
/** @var string $pageTitle */
/** @var string $navActive */
$pageTitle = $pageTitle ?? 'NovaWeb Studios';
$navActive = $navActive ?? '';
$userNav = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="NovaWeb Studios — modern websites, branding, and digital solutions.">
  <title><?= e($pageTitle) ?></title>
  <?php require __DIR__ . '/fonts_head.php'; ?>
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body class="page-loading <?= isset($bodyClass) ? e((string) $bodyClass) : '' ?>">
  <div class="page-loader" id="pageLoader" aria-hidden="true">
    <div class="loader-orbit">
      <span></span><span></span><span></span>
    </div>
    <p class="loader-text">NovaWeb Studios</p>
  </div>

  <div class="bg-grid" aria-hidden="true"></div>
  <div class="bg-glow bg-glow--1" aria-hidden="true"></div>
  <div class="bg-glow bg-glow--2" aria-hidden="true"></div>

  <header class="site-header" id="siteHeader">
    <div class="container header__inner">
      <a class="logo" href="<?= e(asset('index.html')) ?>">
        <span class="logo__mark">◆</span>
        <span class="logo__text">NovaWeb <em>Studios</em></span>
      </a>
      <nav class="nav" id="mainNav" aria-label="Primary">
        <a class="nav__link <?= $navActive === 'home' ? 'is-active' : '' ?>" href="<?= e(asset('index.html')) ?>">Home</a>
        <a class="nav__link <?= $navActive === 'about' ? 'is-active' : '' ?>" href="<?= e(asset('about.html')) ?>">About</a>
        <a class="nav__link <?= $navActive === 'contact' ? 'is-active' : '' ?>" href="<?= e(asset('contact.html')) ?>">Contact</a>
        <a class="nav__link <?= $navActive === 'join' ? 'is-active' : '' ?>" href="<?= e(asset('join.html')) ?>">Careers</a>
        <?php if ($userNav): ?>
          <a class="nav__link <?= $navActive === 'dashboard' ? 'is-active' : '' ?>" href="<?= e(asset('dashboard.php')) ?>">Dashboard</a>
          <a class="nav__link nav__link--cta" href="<?= e(asset('request-project.php')) ?>">New Request</a>
        <?php else: ?>
          <a class="nav__link" href="<?= e(asset('login.php')) ?>">Login</a>
          <a class="nav__link nav__link--cta" href="<?= e(asset('register.php')) ?>">Register</a>
        <?php endif; ?>
      </nav>
      <button class="nav-toggle" id="navToggle" type="button" aria-label="Open menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </header>

  <main class="site-main">
