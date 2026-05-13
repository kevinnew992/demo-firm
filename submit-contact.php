<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . site_url('contact.html'));
    exit;
}

$name = sanitize_string($_POST['name'] ?? '', 120);
$email = sanitize_email($_POST['email'] ?? '');
$phone = sanitize_string($_POST['phone'] ?? '', 40);
$company = sanitize_string($_POST['company'] ?? '', 160);
$message = sanitize_string($_POST['message'] ?? '', 5000);

$errors = [];
if ($name === '') {
    $errors[] = 'Name is required.';
}
if (!is_valid_email($email)) {
    $errors[] = 'Valid email is required.';
}
if ($message === '') {
    $errors[] = 'Message is required.';
}

if ($errors) {
    header('Location: ' . site_url('contact.html?err=1'));
    exit;
}

$stmt = db()->prepare('INSERT INTO contact_messages (name, email, phone, company, message) VALUES (?,?,?,?,?)');
$stmt->execute([$name, $email, $phone, $company, $message]);

header('Location: ' . site_url('contact.html?sent=1'));
exit;
