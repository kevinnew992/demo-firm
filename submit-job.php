<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . site_url('join.html'));
    exit;
}

$fullName = sanitize_string($_POST['full_name'] ?? '', 120);
$email = sanitize_email($_POST['email'] ?? '');
$phone = sanitize_string($_POST['phone'] ?? '', 40);
$position = sanitize_string($_POST['position'] ?? '', 120);
$cover = sanitize_string($_POST['cover_letter'] ?? '', 8000);

$errors = [];
if ($fullName === '') {
    $errors[] = 'Full name is required.';
}
if (!is_valid_email($email)) {
    $errors[] = 'Valid email is required.';
}
if ($phone === '') {
    $errors[] = 'Phone is required.';
}
if ($position === '') {
    $errors[] = 'Position is required.';
}
if ($cover === '') {
    $errors[] = 'Cover letter is required.';
}

if (!isset($_FILES['cv']) || !is_array($_FILES['cv']) || ($_FILES['cv']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
    $errors[] = 'CV file is required.';
}

$cvNameStored = '';
if (!$errors && isset($_FILES['cv']) && is_array($_FILES['cv'])) {
    $f = $_FILES['cv'];
    if ((int) $f['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Upload failed. Please try again.';
    } else {
        if ((int) $f['size'] > 5 * 1024 * 1024) {
            $errors[] = 'CV must be 5MB or smaller.';
        } else {
            $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
            $allowed = ['pdf', 'doc', 'docx'];
            if (!in_array($ext, $allowed, true)) {
                $errors[] = 'CV must be PDF, DOC, or DOCX.';
            } else {
                $mime = '';
                if (function_exists('finfo_open')) {
                    $fi = finfo_open(FILEINFO_MIME_TYPE);
                    if ($fi) {
                        $mime = (string) finfo_file($fi, $f['tmp_name']);
                        finfo_close($fi);
                    }
                } elseif (function_exists('mime_content_type')) {
                    $mime = (string) mime_content_type($f['tmp_name']);
                }
                $okMimes = [
                    'application/pdf',
                    'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                ];
                if (!in_array($mime, $okMimes, true)) {
                    $errors[] = 'Invalid file type.';
                } else {
                    $uploadDir = __DIR__ . '/uploads/cvs/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    $safeBase = preg_replace('/[^a-zA-Z0-9_-]+/', '_', pathinfo($f['name'], PATHINFO_FILENAME));
                    $safeBase = $safeBase !== '' ? $safeBase : 'cv';
                    $newName = $safeBase . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
                    $dest = $uploadDir . $newName;
                    if (!move_uploaded_file($f['tmp_name'], $dest)) {
                        $errors[] = 'Could not save upload.';
                    } else {
                        $cvNameStored = $newName;
                    }
                }
            }
        }
    }
}

if ($errors) {
    header('Location: ' . site_url('join.html?applyerr=1'));
    exit;
}

$stmt = db()->prepare('INSERT INTO job_applications (full_name, email, phone, position, cover_letter, cv_filename) VALUES (?,?,?,?,?,?)');
$stmt->execute([$fullName, $email, $phone, $position, $cover, $cvNameStored]);

header('Location: ' . site_url('join.html?applied=1'));
exit;
