<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

logout_admin();
set_flash('success', 'Signed out of admin panel.');
header('Location: ' . site_url('admin/login.php'));
exit;
