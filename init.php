<?php
// includes/init.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

function e($str) { return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8'); }

function path_depth_prefix(): string {
    $dir = trim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    if ($dir === '') return '';
    $depth = substr_count($dir, '/');
    return str_repeat('../', $depth);
}

function redirect(string $relativePath): void {
    $prefix = path_depth_prefix();
    header('Location: ' . $prefix . ltrim($relativePath, '/'));
    exit;
}

function is_logged_in(): bool { return !empty($_SESSION['user_id']); }

function current_user(mysqli $db): ?array {
    static $cached = null;
    if ($cached !== null) return $cached;
    if (!is_logged_in()) return null;
    $stmt = $db->prepare('SELECT id, name, email, created_at FROM users WHERE id = ?');
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $res = $stmt->get_result();
    $cached = $res->fetch_assoc() ?: null;
    $stmt->close();
    return $cached;
}

function require_login(): void {
    if (!is_logged_in()) {
        $_SESSION['flash'] = ['type' => 'warning', 'msg' => 'Please login to continue.'];
        redirect('auth/login.php');
    }
}

function set_flash(string $type, string $msg): void { $_SESSION['flash'] = ['type'=>$type,'msg'=>$msg]; }
function get_flash(): ?array {
    if (!empty($_SESSION['flash'])) { $f = $_SESSION['flash']; unset($_SESSION['flash']); return $f; }
    return null;
}
