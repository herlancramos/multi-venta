<?php
// config/auth.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user']) && !empty($_SESSION['user']['id']);
}

function currentUser() {
    return $_SESSION['user'] ?? null;
}

function currentTiendaId() {
    $user = currentUser();
    return $user['tienda_asignada_id'] ?? null;
}

function isSuperAdmin() {
    $user = currentUser();
    return $user && $user['rol'] === 'super_admin';
}

function isAdminTienda() {
    $user = currentUser();
    return $user && $user['rol'] === 'admin_tienda';
}

function isVendedor() {
    $user = currentUser();
    return $user && $user['rol'] === 'vendedor';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

function requireSuperAdmin() {
    requireLogin();
    if (!isSuperAdmin()) {
        http_response_code(403);
        die("Acceso denegado. Se requiere rol de Super Administrador.");
    }
}

function requireAdminTienda() {
    requireLogin();
    $user = currentUser();
    if (!$user || ($user['rol'] !== 'admin_tienda' && $user['rol'] !== 'super_admin')) {
        http_response_code(403);
        die("Acceso denegado. Se requiere rol de Administrador de Tienda.");
    }
}

function requirePersonalTienda() {
    requireLogin();
    $user = currentUser();
    if (!$user || !in_array($user['rol'], ['admin_tienda', 'vendedor', 'super_admin'])) {
        http_response_code(403);
        die("Acceso denegado. Se requiere ser personal de la tienda.");
    }
}

function requireVendedor() {
    requireLogin();
    $allowed = ['vendedor', 'admin_tienda', 'super_admin'];
    $user = currentUser();
    if (!in_array($user['rol'], $allowed)) {
        http_response_code(403);
        die("Acceso denegado. Se requiere rol de Vendedor o superior.");
    }
}

function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}