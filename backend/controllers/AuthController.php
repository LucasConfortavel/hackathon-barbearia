<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Barber.php';
require_once __DIR__ . '/../models/ActivityLog.php';
require_once __DIR__ . '/../middleware/Auth.php';
require_once __DIR__ . '/../middleware/Validator.php';

/**
 * Controller de Autenticação
 */
class AuthController {
    private $userModel;
    private $barberModel;
    private $logModel;
    
    public function __construct() {
        $this->userModel = new User();
        $this->barberModel = new Barber();
        $this->logModel = new ActivityLog();
    }
    
    /**
     * Login
     */
    public function login() {
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Validar dados
            $errors = Validator::validate($data, [
                'email' => ['required', 'email'],
                'password' => ['required']
            ]);
            
            if (!empty($errors)) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Dados inválidos',
                    'errors' => $errors
                ]);
                return;
            }
            
            // Buscar usuário
            $user = $this->userModel->findByEmail($data['email']);
            
            if (!$user) {
                http_response_code(401);
                echo json_encode([
                    'success' => false,
                    'message' => 'Email ou senha incorretos'
                ]);
                return;
            }
            
            // Verificar senha
            if (!$this->userModel->verifyPassword($data['password'], $user['password'])) {
                http_response_code(401);
                echo json_encode([
                    'success' => false,
                    'message' => 'Email ou senha incorretos'
                ]);
                return;
            }
            
            // Fazer login
            Auth::login($user);
            
            // Registrar log
            $this->logModel->log([
                'user_id' => $user['id'],
                'action' => 'login',
                'description' => 'Usuário fez login no sistema'
            ]);
            
            // Remover senha do retorno
            unset($user['password']);
            
            echo json_encode([
                'success' => true,
                'message' => 'Login realizado com sucesso',
                'user' => $user
            ]);
            
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Erro ao fazer login: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Register
     */
    public function register() {
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Validar dados
            $errors = Validator::validate($data, [
                'name' => ['required', ['min', 3]],
                'email' => ['required', 'email'],
                'password' => ['required', 'password'],
                'phone' => ['phone']
            ]);
            
            if (!empty($errors)) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Dados inválidos',
                    'errors' => $errors
                ]);
                return;
            }
            
            // Verificar se email já existe
            if ($this->userModel->emailExists($data['email'])) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Este email já está cadastrado'
                ]);
                return;
            }
            
            // Criar usuário
            $userId = $this->userModel->create([
                'name' => Validator::sanitizeString($data['name']),
                'email' => Validator::sanitizeEmail($data['email']),
                'password' => $data['password'],
                'phone' => $data['phone'] ?? null,
                'role' => 'client' // Registro padrão é cliente
            ]);
            
            // Buscar usuário criado
            $user = $this->userModel->findById($userId);
            
            // Fazer login automático
            Auth::login($user);
            
            // Registrar log
            $this->logModel->log([
                'user_id' => $userId,
                'action' => 'register',
                'description' => 'Novo usuário registrado no sistema'
            ]);
            
            // Remover senha do retorno
            unset($user['password']);
            
            echo json_encode([
                'success' => true,
                'message' => 'Cadastro realizado com sucesso',
                'user' => $user
            ]);
            
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Erro ao registrar: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Logout
     */
    public function logout() {
        try {
            $user = Auth::user();
            
            // Registrar log
            if ($user) {
                $this->logModel->log([
                    'user_id' => $user['id'],
                    'action' => 'logout',
                    'description' => 'Usuário fez logout do sistema'
                ]);
            }
            
            Auth::logout();
            
            echo json_encode([
                'success' => true,
                'message' => 'Logout realizado com sucesso'
            ]);
            
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Erro ao fazer logout: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Get Current User
     */
    public function me() {
        try {
            Auth::requireAuth();
            
            $user = Auth::user();
            $userId = $user['id'];
            
            // Buscar dados completos do usuário
            $userData = $this->userModel->findById($userId);
            
            // Se for barbeiro, buscar dados do barbeiro
            if ($user['role'] === 'barber') {
                $barberData = $this->barberModel->findByUserId($userId);
                if ($barberData) {
                    $userData['barber'] = $barberData;
                }
            }
            
            // Remover senha
            unset($userData['password']);
            
            echo json_encode([
                'success' => true,
                'user' => $userData
            ]);
            
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Erro ao obter usuário: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Update Profile
     */
    public function updateProfile() {
        try {
            Auth::requireAuth();
            
            $user = Auth::user();
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Validar dados
            $errors = Validator::validate($data, [
                'name' => [['min', 3]],
                'email' => ['email'],
                'phone' => ['phone']
            ]);
            
            if (!empty($errors)) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Dados inválidos',
                    'errors' => $errors
                ]);
                return;
            }
            
            // Verificar se email já existe (excluindo o próprio usuário)
            if (isset($data['email']) && $this->userModel->emailExists($data['email'], $user['id'])) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Este email já está em uso'
                ]);
                return;
            }
            
            // Atualizar usuário
            $updateData = [];
            if (isset($data['name'])) $updateData['name'] = Validator::sanitizeString($data['name']);
            if (isset($data['email'])) $updateData['email'] = Validator::sanitizeEmail($data['email']);
            if (isset($data['phone'])) $updateData['phone'] = $data['phone'];
            if (isset($data['avatar'])) $updateData['avatar'] = $data['avatar'];
            
            $this->userModel->update($user['id'], $updateData);
            
            // Registrar log
            $this->logModel->log([
                'user_id' => $user['id'],
                'action' => 'update_profile',
                'description' => 'Usuário atualizou o perfil'
            ]);
            
            // Buscar usuário atualizado
            $updatedUser = $this->userModel->findById($user['id']);
            unset($updatedUser['password']);
            
            echo json_encode([
                'success' => true,
                'message' => 'Perfil atualizado com sucesso',
                'user' => $updatedUser
            ]);
            
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Erro ao atualizar perfil: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Change Password
     */
    public function changePassword() {
        try {
            Auth::requireAuth();
            
            $user = Auth::user();
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Validar dados
            $errors = Validator::validate($data, [
                'current_password' => ['required'],
                'new_password' => ['required', 'password']
            ]);
            
            if (!empty($errors)) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Dados inválidos',
                    'errors' => $errors
                ]);
                return;
            }
            
            // Buscar usuário
            $userData = $this->userModel->findById($user['id']);
            
            // Verificar senha atual
            if (!$this->userModel->verifyPassword($data['current_password'], $userData['password'])) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Senha atual incorreta'
                ]);
                return;
            }
            
            // Atualizar senha
            $this->userModel->updatePassword($user['id'], $data['new_password']);
            
            // Registrar log
            $this->logModel->log([
                'user_id' => $user['id'],
                'action' => 'change_password',
                'description' => 'Usuário alterou a senha'
            ]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Senha alterada com sucesso'
            ]);
            
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Erro ao alterar senha: ' . $e->getMessage()
            ]);
        }
    }
}

// Roteamento
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

$controller = new AuthController();

switch ($action) {
    case 'login':
        if ($method === 'POST') {
            $controller->login();
        }
        break;
    
    case 'register':
        if ($method === 'POST') {
            $controller->register();
        }
        break;
    
    case 'logout':
        if ($method === 'POST') {
            $controller->logout();
        }
        break;
    
    case 'me':
        if ($method === 'GET') {
            $controller->me();
        }
        break;
    
    case 'update-profile':
        if ($method === 'PUT' || $method === 'POST') {
            $controller->updateProfile();
        }
        break;
    
    case 'change-password':
        if ($method === 'PUT' || $method === 'POST') {
            $controller->changePassword();
        }
        break;
    
    default:
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Endpoint não encontrado'
        ]);
}
