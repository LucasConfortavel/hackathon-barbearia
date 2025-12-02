<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/Auth.php';

header('Content-Type: application/json');

$auth = Auth::authenticate();
if (!$auth['success'] || $auth['user']['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Acesso negado']);
    exit;
}

try {
    $db = Database::getInstance()->getConnection();
    
    $stmt = $db->prepare("
        SELECT 
            u.name,
            COUNT(a.id) as appointments
        FROM users u
        LEFT JOIN appointments a ON u.id = a.barber_id 
            AND MONTH(a.appointment_date) = MONTH(CURDATE())
            AND YEAR(a.appointment_date) = YEAR(CURDATE())
        WHERE u.role = 'barber'
        GROUP BY u.id, u.name
        ORDER BY appointments DESC
        LIMIT 10
    ");
    $stmt->execute();
    
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao buscar estatísticas de barbeiros']);
}
