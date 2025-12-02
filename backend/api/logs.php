<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/ActivityLog.php';
require_once __DIR__ . '/../middleware/Auth.php';

/**
 * API de Logs (Admin)
 */

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

$logModel = new ActivityLog();

try {
    switch ($action) {
        case 'list':
            // Listar logs (apenas admin)
            if ($method === 'GET') {
                Auth::requireAdmin();
                
                $filters = [
                    'user_id' => $_GET['user_id'] ?? null,
                    'action' => $_GET['action'] ?? null,
                    'entity_type' => $_GET['entity_type'] ?? null
                ];
                
                $limit = $_GET['limit'] ?? 100;
                
                $logs = $logModel->listAll($filters, $limit);
                
                echo json_encode([
                    'success' => true,
                    'logs' => $logs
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
