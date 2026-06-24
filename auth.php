<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function current_user() {
    return $_SESSION['user'] ?? null;
}
function require_login() {
    if (!current_user()) { header('Location: /eclinic/pages/login.php'); exit; }
}
function require_role(...$roles) {
    require_login();
    if (!in_array($_SESSION['user']['role'], $roles)) {
        http_response_code(403);
        die('Akses ditolak untuk role: '.$_SESSION['user']['role']);
    }
}
function flash($key, $val=null) {
    if ($val === null) { $v = $_SESSION['flash'][$key] ?? null; unset($_SESSION['flash'][$key]); return $v; }
    $_SESSION['flash'][$key] = $val;
}
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function base_url(){ return '/eclinic'; }
