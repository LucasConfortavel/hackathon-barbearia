<?php
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../middleware/Auth.php';
require_once __DIR__ . '/../../../models/Notification.php';

header('Content-Type: application/json');

$auth = Auth::authenticate();
if (!$auth['success'] || $auth['user']['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Acesso negado']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$title = $input['title'] ?? '';
$message = $input['message'] ?? '';
$recipientType = $input['recipientType'] ?? 'all';
$specificRecipient = $input['specificRecipient'] ?? null;

try {
    $db = Database::getInstance()->getConnection();
    $userIds = [];
    
    // Determine recipients
    if ($recipientType === 'all') {
        $stmt = $db->query("SELECT id FROM users");
        $userIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
    } elseif ($recipientType === 'clients') {
        $stmt = $db->query("SELECT id FROM users WHERE role = 'client'");
        $userIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
    } elseif ($recipientType === 'barbers') {
        $stmt = $db->query("SELECT id FROM users WHERE role = 'barber'");
        $userIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
    } elseif ($recipientType === 'specific' && $specificRecipient) {
        // Parse specific recipient (format: "client-123" or "barber-456")
        $parts = explode('-', $specificRecipient);
        if (count($parts) === 2) {
            $userIds = [(int)$parts[1]];
        }
    }
    
    // Create notifications for all recipients
    $notificationModel = new Notification($db);
    $count = 0;
    
    foreach ($userIds as $userId) {
        $notificationModel->create($userId, 'admin', $title, $message);
        $count++;
    }
    
    echo json_encode([
        'success' => true,
        'message' => "Notificação enviada para {$count} usuário(s)"
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao enviar notificação: ' . $e->getMessage()]);
}
