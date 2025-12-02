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
    
    // Get revenue for last 6 months
    $stmt = $db->prepare("
        SELECT 
            DATE_FORMAT(a.appointment_date, '%b') as month,
            COALESCE(SUM(s.price), 0) as revenue
        FROM appointments a
        JOIN services s ON a.service_id = s.id
        WHERE a.appointment_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
        AND a.status = 'completed'
        GROUP BY MONTH(a.appointment_date), YEAR(a.appointment_date)
        ORDER BY a.appointment_date ASC
    ");
    $stmt->execute();
    
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao buscar receita']);
}
