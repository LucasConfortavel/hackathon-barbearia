<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Notification.php';
require_once __DIR__ . '/../middleware/Auth.php';

/**
 * API de Notificações
 */

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

$notificationModel = new Notification();

try {
    switch ($action) {
        case 'list':
            // Listar notificações do usuário
            if ($method === 'GET') {
                Auth::requireAuth();
                
                $user = Auth::user();
                $unreadOnly = isset($_GET['unread']) && $_GET['unread'] === 'true';
                
                $notifications = $notificationModel->listByUser($user['id'], $unreadOnly);
                
                echo json_encode([
                    'success' => true,
                    'notifications' => $notifications
                ]);
            }
            break;
        
        case 'count':
            // Contar notificações não lidas
            if ($method === 'GET') {
                Auth::requireAuth();
                
                $user = Auth::user();
                $count = $notificationModel->countUnread($user['id']);
                
                echo json_encode([
                    'success' => true,
                    'count' => $count
                ]);
            }
            break;
        
        case 'mark-read':
            // Marcar como lida
            if ($method === 'POST') {
                Auth::requireAuth();
                
                $id = $_GET['id'] ?? null;
                
                if (!$id) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'ID não fornecido']);
                    break;
                }
                
                $notificationModel->markAsRead($id);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Notificação marcada como lida'
                ]);
            }
            break;
        
        case 'mark-all-read':
            // Marcar todas como lidas
            if ($method === 'POST') {
                Auth::requireAuth();
                
                $user = Auth::user();
                $notificationModel->markAllAsRead($user['id']);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Todas as notificações foram marcadas como lidas'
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
