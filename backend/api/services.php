<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Service.php';
require_once __DIR__ . '/../middleware/Auth.php';

/**
 * API de Serviços
 */

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

$serviceModel = new Service();

try {
    switch ($action) {
        case 'list':
            // Listar todos os serviços
            if ($method === 'GET') {
                $activeOnly = isset($_GET['active']) && $_GET['active'] === 'true';
                $services = $activeOnly ? $serviceModel->listActive() : $serviceModel->listAll();
                
                echo json_encode([
                    'success' => true,
                    'services' => $services
                ]);
            }
            break;
        
        case 'get':
            // Obter serviço por ID
            if ($method === 'GET') {
                $id = $_GET['id'] ?? null;
                
                if (!$id) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'ID não fornecido']);
                    break;
                }
                
                $service = $serviceModel->findById($id);
                
                if (!$service) {
                    http_response_code(404);
                    echo json_encode(['success' => false, 'message' => 'Serviço não encontrado']);
                    break;
                }
                
                echo json_encode([
                    'success' => true,
                    'service' => $service
                ]);
            }
            break;
        
        case 'create':
            // Criar serviço (apenas admin)
            if ($method === 'POST') {
                Auth::requireAdmin();
                
                $data = json_decode(file_get_contents('php://input'), true);
                
                $id = $serviceModel->create($data);
                $service = $serviceModel->findById($id);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Serviço criado com sucesso',
                    'service' => $service
                ]);
            }
            break;
        
        case 'update':
            // Atualizar serviço (apenas admin)
            if ($method === 'PUT' || $method === 'POST') {
                Auth::requireAdmin();
                
                $data = json_decode(file_get_contents('php://input'), true);
                $id = $data['id'] ?? $_GET['id'] ?? null;
                
                if (!$id) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'ID não fornecido']);
                    break;
                }
                
                $serviceModel->update($id, $data);
                $service = $serviceModel->findById($id);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Serviço atualizado com sucesso',
                    'service' => $service
                ]);
            }
            break;
        
        case 'delete':
            // Deletar serviço (apenas admin)
            if ($method === 'DELETE' || $method === 'POST') {
                Auth::requireAdmin();
                
                $id = $_GET['id'] ?? null;
                
                if (!$id) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'ID não fornecido']);
                    break;
                }
                
                $serviceModel->delete($id);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Serviço deletado com sucesso'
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
