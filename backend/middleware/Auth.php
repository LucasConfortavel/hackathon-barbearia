<?php
/**
 * Middleware de Autenticação
 * Gerencia sessões e permissões de acesso
 */
class Auth {
    
    /**
     * Iniciar sessão
     */
    public static function startSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    
    /**
     * Fazer login
     */
    public static function login($user) {
        self::startSession();
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_avatar'] = $user['avatar'] ?? null;
        $_SESSION['logged_in'] = true;
        $_SESSION['login_time'] = time();
        
        // Regenerar ID da sessão para segurança
        session_regenerate_id(true);
        
        return true;
    }
    
    /**
     * Fazer logout
     */
    public static function logout() {
        self::startSession();
        
        // Limpar variáveis de sessão
        $_SESSION = array();
        
        // Destruir cookie de sessão
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
        
        // Destruir sessão
        session_destroy();
        
        return true;
    }
    
    /**
     * Verificar se está logado
     */
    public static function check() {
        self::startSession();
        
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
    
    /**
     * Obter usuário atual
     */
    public static function user() {
        self::startSession();
        
        if (!self::check()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'],
            'email' => $_SESSION['user_email'],
            'role' => $_SESSION['user_role'],
            'avatar' => $_SESSION['user_avatar'] ?? null
        ];
    }
    
    /**
     * Obter ID do usuário
     */
    public static function id() {
        $user = self::user();
        return $user ? $user['id'] : null;
    }
    
    /**
     * Verificar role
     */
    public static function hasRole($role) {
        self::startSession();
        
        if (!self::check()) {
            return false;
        }
        
        return $_SESSION['user_role'] === $role;
    }
    
    /**
     * Verificar se é admin
     */
    public static function isAdmin() {
        return self::hasRole('admin');
    }
    
    /**
     * Verificar se é barbeiro
     */
    public static function isBarber() {
        return self::hasRole('barber');
    }
    
    /**
     * Verificar se é cliente
     */
    public static function isClient() {
        return self::hasRole('client');
    }
    
    /**
     * Require authentication
     */
    public static function requireAuth() {
        if (!self::check()) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Não autenticado. Faça login para continuar.'
            ]);
            exit;
        }
    }
    
    /**
     * Require role
     */
    public static function requireRole($role) {
        self::requireAuth();
        
        if (!self::hasRole($role)) {
            http_response_code(403);
            echo json_encode([
                'success' => false,
                'message' => 'Acesso negado. Você não tem permissão.'
            ]);
            exit;
        }
    }
    
    /**
     * Require admin
     */
    public static function requireAdmin() {
        self::requireRole('admin');
    }
}
