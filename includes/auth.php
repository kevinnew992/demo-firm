<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

/**
 * Public URL path of the app (leading slash, no trailing slash), e.g. "/basics".
 * If SITE_BASE in config is non-empty, it wins. Otherwise computed from DOCUMENT_ROOT vs project root.
 */
function public_base_path(): string
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }
    if (defined('SITE_BASE') && SITE_BASE !== '' && SITE_BASE !== 'auto') {
        return $cached = rtrim((string) SITE_BASE, '/');
    }
    $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
    if ($docRoot === '') {
        return $cached = '';
    }
    $docReal = realpath($docRoot);
    $projReal = realpath(dirname(__DIR__));
    if ($docReal === false || $projReal === false) {
        return $cached = '';
    }
    $docReal = rtrim(str_replace('\\', '/', $docReal), '/');
    $projReal = rtrim(str_replace('\\', '/', $projReal), '/');
    if (!str_starts_with($projReal, $docReal)) {
        return $cached = '';
    }
    if ($projReal === $docReal) {
        return $cached = '';
    }
    $sub = substr($projReal, strlen($docReal));
    return $cached = '/' . ltrim($sub, '/');
}

function configure_session_cookie(): void
{
    if (session_status() !== PHP_SESSION_NONE) {
        return;
    }
    $path = public_base_path();
    $cookiePath = ($path === '' || $path === '/') ? '/' : $path . '/';
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ((int) ($_SERVER['SERVER_PORT'] ?? 0) === 443);
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => $cookiePath,
        'domain' => '',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

configure_session_cookie();

if (PHP_SAPI === 'cli' || PHP_SAPI === 'phpdbg') {
    ini_set('session.save_path', sys_get_temp_dir());
}

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_start();
}

function sanitize_string(?string $value, int $max = 5000): string
{
    $value = $value ?? '';
    $value = trim($value);
    if (mb_strlen($value) > $max) {
        $value = mb_substr($value, 0, $max);
    }
    return $value;
}

function sanitize_email(?string $email): string
{
    $email = trim((string) $email);
    if ($email === '') {
        return '';
    }
    $email = preg_replace('/\s+/', '', $email);
    return mb_strtolower($email);
}

function is_valid_email(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Safe in-site redirect target after login (relative to site root, no protocol / scheme).
 */
function safe_redirect_path(?string $path): string
{
    $path = trim((string) $path);
    if ($path === '' || strlen($path) > 220) {
        return '';
    }
    if (str_contains($path, "\r") || str_contains($path, "\n") || str_contains($path, "\0")) {
        return '';
    }
    if (preg_match('#^(https?:)?//#i', $path)) {
        return '';
    }
    if (str_contains($path, '..') || str_contains($path, '\\')) {
        return '';
    }
    if ($path[0] === '/') {
        return '';
    }
    if (str_starts_with($path, 'admin/')) {
        return '';
    }

    $qPos = strpos($path, '?');
    if ($qPos !== false) {
        $file = substr($path, 0, $qPos);
        $query = substr($path, $qPos + 1);
        if (strlen($query) > 120 || preg_match('#[^A-Za-z0-9_=&%.-]#', $query)) {
            return '';
        }
    } else {
        $file = $path;
    }

    if ($file === '' || !preg_match('#^[A-Za-z0-9][A-Za-z0-9_.-]*(/[A-Za-z0-9_.-]+)*$#', $file)) {
        return '';
    }

    return $path;
}

/**
 * Current request as a safe return path (e.g. request-project.php), or empty.
 */
function login_intended_path(): string
{
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    if ($uri === '') {
        return '';
    }
    $pathOnly = (string) (parse_url($uri, PHP_URL_PATH) ?? '');
    $query = parse_url($uri, PHP_URL_QUERY);
    $pathOnly = str_replace('\\', '/', $pathOnly);

    $base = public_base_path();
    if ($base !== '') {
        if ($pathOnly === $base || $pathOnly === $base . '/') {
            return '';
        }
        $prefix = $base . '/';
        if (!str_starts_with($pathOnly, $prefix)) {
            return '';
        }
        $relPath = substr($pathOnly, strlen($prefix));
    } else {
        $relPath = ltrim($pathOnly, '/');
    }

    $relPath = ltrim($relPath, '/');
    if ($relPath === '' || str_starts_with($relPath, 'login.php')) {
        return '';
    }

    $full = $relPath . ($query !== null && $query !== '' ? '?' . $query : '');

    return safe_redirect_path($full);
}

function current_user(): ?array
{
    if (!empty($_SESSION['user_id'])) {
        return [
            'id' => (int) $_SESSION['user_id'],
            'full_name' => (string) ($_SESSION['user_name'] ?? ''),
            'email' => (string) ($_SESSION['user_email'] ?? ''),
            'phone' => (string) ($_SESSION['user_phone'] ?? ''),
        ];
    }
    return null;
}

function current_admin(): ?array
{
    if (!empty($_SESSION['admin_id'])) {
        return [
            'id' => (int) $_SESSION['admin_id'],
            'username' => (string) ($_SESSION['admin_username'] ?? ''),
            'email' => (string) ($_SESSION['admin_email'] ?? ''),
        ];
    }
    return null;
}

function require_user_login(): void
{
    if (current_user() !== null) {
        return;
    }
    $target = login_intended_path();
    $qs = $target !== '' ? ('?return=' . rawurlencode($target)) : '';
    header('Location: ' . site_url('login.php') . $qs);
    exit;
}

function require_admin_login(): void
{
    if (current_admin() !== null) {
        return;
    }
    header('Location: ' . site_url('admin/login.php'));
    exit;
}

function site_url(string $path = ''): string
{
    $base = public_base_path();
    $path = ltrim($path, '/');
    if ($base === '') {
        return '/' . $path;
    }
    return $base . '/' . $path;
}

function asset(string $path): string
{
    return site_url($path);
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (empty($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $f;
}

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function login_user(array $row): void
{
    logout_admin();
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $row['id'];
    $_SESSION['user_name'] = $row['full_name'];
    $_SESSION['user_email'] = $row['email'];
    $_SESSION['user_phone'] = $row['phone'] ?? '';
}

function login_admin(array $row): void
{
    logout_user();
    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int) $row['id'];
    $_SESSION['admin_username'] = $row['username'];
    $_SESSION['admin_email'] = $row['email'];
}

function logout_user(): void
{
    unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email'], $_SESSION['user_phone']);
}

function logout_admin(): void
{
    unset($_SESSION['admin_id'], $_SESSION['admin_username'], $_SESSION['admin_email']);
}
