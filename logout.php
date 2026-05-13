<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

logout_user();
set_flash('success', 'You have been logged out.');
header('Location: ' . site_url('login.php'));
exit;
