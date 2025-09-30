<?php
// Database configuration and connection helper
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'ecommerce');
define('DB_USER', 'root');
define('DB_PASS', '');

function get_db_connection(): mysqli {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die('Database connection failed: ' . $conn->connect_error);
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in(): bool {
    return isset($_SESSION['user']);
}

function is_admin(): bool {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: ' . url('auth/login.php'));
        exit;
    }
}

function require_admin(): void {
    if (!is_admin()) {
        header('Location: ' . url('admin/login.php'));
        exit;
    }
}

function h(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void {
    header('Location: ' . (preg_match('/^https?:/i',$path) ? $path : url($path)));
    exit;
}

?>

<?php
// URL helpers for running the app in a subfolder (e.g. /Final Project)
// Computes the base path from DOCUMENT_ROOT and this config file's directory
if (!function_exists('base_path_url')) {
    function base_path_url(): string {
        $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? rtrim(str_replace('\\','/', $_SERVER['DOCUMENT_ROOT']), '/') : '';
        $appRoot = rtrim(str_replace('\\','/', realpath(__DIR__)), '/');
        $rawBase = $docRoot && str_starts_with($appRoot, $docRoot)
            ? substr($appRoot, strlen($docRoot))
            : '';
        $rawBase = '/' . ltrim($rawBase, '/');
        $segments = array_filter(explode('/', trim($rawBase, '/')));
        $encoded = array_map('rawurlencode', $segments);
        return $encoded ? '/' . implode('/', $encoded) : '';
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string {
        $base = base_path_url();
        $path = ltrim($path, '/');
        return $base . ($path !== '' ? '/' . $path : '');
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string {
        return url(ltrim($path, '/'));
    }
}

