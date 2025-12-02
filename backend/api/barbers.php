<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Barber.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../middleware/Auth.php';

/**
 * API de Barbeiros
 */

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

$barberModel = new Barber();
$userModel = new User();

try {
    switch ($action) {
        case 'list':
            // Listar barbeiros
            if ($method === 'GET') {
                $availableOnly = isset($_GET['available']) && $_GET['available'] === 'true';
                $barbers = $availableOnly ? $barberModel->listAvailable() : $barberModel->listAll();
                
                echo json_encode([
                    'success' => true,
                    'barbers' => $barbers
                ]);
            }
            break;
        
        case 'get':
            // Obter barbeiro por ID
            if ($method === 'GET') {
                $id = $_GET['id'] ?? null;
                
                if (!$id) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'ID não fornecido']);
                    break;
                }
                
                $barber = $barberModel->findById($id);
                
                if (!$barber) {
                    http_response_code(404);
                    echo json_encode(['success' => false, 'message' => 'Barbeiro não encontrado']);
                    break;
                }
                
                echo json_encode([
                    'success' => true,
                    'barber' => $barber
                ]);
            }
            break;
        
        case 'stats':
            // Obter estatísticas do barbeiro
            if ($method === 'GET') {
                Auth::requireAuth();
                
                $id = $_GET['id'] ?? null;
                
                if (!$id) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'ID não fornecido']);
                    break;
                }
                
                $stats = $barberModel->getStats($id);
                
                echo json_encode([
                    'success' => true,
                    'stats' => $stats
                ]);
            }
            break;
        
        case 'update':
            // Atualizar barbeiro
            if ($method === 'PUT' || $method === 'POST') {
                Auth::requireAuth();
                
                $data = json_decode(file_get_contents('php://input'), true);
                $id = $data['id'] ?? $_GET['id'] ?? null;
                
                if (!$id) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'ID não fornecido']);
                    break;
                }
                
                $barberModel->update($id, $data);
                $barber = $barberModel->findById($id);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Barbeiro atualizado com sucesso',
                    'barber' => $barber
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
