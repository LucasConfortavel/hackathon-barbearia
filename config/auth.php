<?php
/**
 * Sistema de Autenticação e Sessão
 */

// Iniciar sessão se ainda não foi iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar se usuário está logado
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Obter dados do usuário logado
function getUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'nome' => $_SESSION['user_nome'] ?? '',
        'email' => $_SESSION['user_email'] ?? '',
        'tipo' => $_SESSION['user_tipo'] ?? 'cliente',
        'foto' => $_SESSION['user_foto'] ?? ''
    ];
}

// Verificar se é admin
function isAdmin() {
    return isLoggedIn() && $_SESSION['user_tipo'] === 'admin';
}

// Verificar se é barbeiro
function isBarbeiro() {
    return isLoggedIn() && $_SESSION['user_tipo'] === 'barbeiro';
}

// Fazer login
function login($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_nome'] = $user['nome'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_tipo'] = $user['tipo'];
    $_SESSION['user_foto'] = $user['foto'] ?? '';
    $_SESSION['last_activity'] = time();
}

// Fazer logout
function logout() {
    session_unset();
    session_destroy();
    header('location: pages/inicio/login.php');
}

// Verificar timeout de sessão (30 minutos)
function checkSessionTimeout() {
    $timeout = 1800; // 30 minutos em segundos
    
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
        logout();
    }
    
    $_SESSION['last_activity'] = time();
}

// Proteger página (requer login)
function requireLogin() {
    if (!isLoggedIn()) {
        header('location:../inicio/login.php');
    }
    checkSessionTimeout();
}

// Proteger página (requer admin)
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('location:dashboard.php');
    }
}

// Gerar token CSRF
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verificar token CSRF
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>
