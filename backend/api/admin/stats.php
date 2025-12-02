<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../middleware/Auth.php';

header('Content-Type: application/json');

// Authenticate and check admin role
$auth = Auth::authenticate();
if (!$auth['success'] || $auth['user']['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Acesso negado']);
    exit;
}

try {
    $db = Database::getInstance()->getConnection();
    
    // Get total clients
    $stmt = $db->query("SELECT COUNT(*) as total FROM users WHERE role = 'client'");
    $totalClients = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Get total barbers
    $stmt = $db->query("SELECT COUNT(*) as total FROM users WHERE role = 'barber'");
    $totalBarbers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Get today's appointments
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM appointments WHERE DATE(appointment_date) = CURDATE()");
    $stmt->execute();
    $todayAppointments = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Get pending appointments
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM appointments WHERE status = 'pending'");
    $stmt->execute();
    $pendingAppointments = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Get monthly revenue
    $stmt = $db->prepare("
        SELECT COALESCE(SUM(s.price), 0) as revenue 
        FROM appointments a 
        JOIN services s ON a.service_id = s.id 
        WHERE MONTH(a.appointment_date) = MONTH(CURDATE()) 
        AND YEAR(a.appointment_date) = YEAR(CURDATE())
        AND a.status = 'completed'
    ");
    $stmt->execute();
    $monthlyRevenue = $stmt->fetch(PDO::FETCH_ASSOC)['revenue'];
    
    // Get total appointments this month
    $stmt = $db->prepare("
        SELECT COUNT(*) as total 
        FROM appointments 
        WHERE MONTH(appointment_date) = MONTH(CURDATE()) 
        AND YEAR(appointment_date) = YEAR(CURDATE())
    ");
    $stmt->execute();
    $totalAppointments = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    echo json_encode([
        'totalClients' => (int)$totalClients,
        'totalBarbers' => (int)$totalBarbers,
        'todayAppointments' => (int)$todayAppointments,
        'pendingAppointments' => (int)$pendingAppointments,
        'monthlyRevenue' => (float)$monthlyRevenue,
        'totalAppointments' => (int)$totalAppointments
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao buscar estatísticas: ' . $e->getMessage()]);
}
