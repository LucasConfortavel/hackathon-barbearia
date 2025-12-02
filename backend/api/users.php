<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Barber.php';
require_once __DIR__ . '/../middleware/Auth.php';
require_once __DIR__ . '/../middleware/Validator.php';

/**
 * API de Usuários (Admin)
 */

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

$userModel = new User();
$barberModel = new Barber();

try {
    switch ($action) {
        case 'list':
            // Listar usuários (apenas admin)
            if ($method === 'GET') {
                Auth::requireAdmin();
                
                $role = $_GET['role'] ?? null;
                
                $users = $role ? $userModel->listByRole($role) : $userModel->listAll();
                
                // Remover senhas
                foreach ($users as &$user) {
                    unset($user['password']);
                }
                
                echo json_encode([
                    'success' => true,
                    'users' => $users
                ]);
            }
            break;
        
        case 'create':
            // Criar usuário (apenas admin)
            if ($method === 'POST') {
                Auth::requireAdmin();
                
                $data = json_decode(file_get_contents('php://input'), true);
                
                // Validar dados
                $errors = Validator::validate($data, [
                    'name' => ['required', ['min', 3]],
                    'email' => ['required', 'email'],
                    'password' => ['required', 'password'],
                    'role' => ['required']
                ]);
                
                if (!empty($errors)) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Dados inválidos', 'errors' => $errors]);
                    break;
                }
                
                // Verificar se email já existe
                if ($userModel->emailExists($data['email'])) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Email já cadastrado']);
                    break;
                }
                
                // Criar usuário
                $userId = $userModel->create($data);
                
                // Se for barbeiro, criar perfil de barbeiro
                if ($data['role'] === 'barber') {
                    $barberModel->create([
                        'user_id' => $userId,
                        'specialties' => $data['specialties'] ?? null,
                        'bio' => $data['bio'] ?? null,
                        'experience_years' => $data['experience_years'] ?? 0
                    ]);
                }
                
                $user = $userModel->findById($userId);
                unset($user['password']);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Usuário criado com sucesso',
                    'user' => $user
                ]);
            }
            break;
        
        case 'update':
            // Atualizar usuário (apenas admin)
            if ($method === 'PUT' || $method === 'POST') {
                Auth::requireAdmin();
                
                $data = json_decode(file_get_contents('php://input'), true);
                $id = $data['id'] ?? $_GET['id'] ?? null;
                
                if (!$id) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'ID não fornecido']);
                    break;
                }
                
                $userModel->update($id, $data);
                $user = $userModel->findById($id);
                unset($user['password']);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Usuário atualizado com sucesso',
                    'user' => $user
                ]);
            }
            break;
        
        case 'delete':
            // Desativar usuário (apenas admin)
            if ($method === 'DELETE' || $method === 'POST') {
                Auth::requireAdmin();
                
                $id = $_GET['id'] ?? null;
                
                if (!$id) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'ID não fornecido']);
                    break;
                }
                
                $userModel->deactivate($id);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Usuário desativado com sucesso'
                ]);
            }
            break;
        
        default:
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Endpoint não encontrado']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
