<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Review.php';
require_once __DIR__ . '/../models/Barber.php';
require_once __DIR__ . '/../models/Notification.php';
require_once __DIR__ . '/../middleware/Auth.php';
require_once __DIR__ . '/../middleware/Validator.php';

/**
 * API de Avaliações
 */

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

$reviewModel = new Review();
$barberModel = new Barber();
$notificationModel = new Notification();

try {
    switch ($action) {
        case 'create':
            // Criar avaliação
            if ($method === 'POST') {
                Auth::requireAuth();
                
                $user = Auth::user();
                $data = json_decode(file_get_contents('php://input'), true);
                
                // Validar dados
                $errors = Validator::validate($data, [
                    'appointment_id' => ['required', 'numeric'],
                    'barber_id' => ['required', 'numeric'],
                    'rating' => ['required', 'rating']
                ]);
                
                if (!empty($errors)) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Dados inválidos', 'errors' => $errors]);
                    break;
                }
                
                // Verificar se já existe avaliação
                if ($reviewModel->hasReview($data['appointment_id'])) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Este agendamento já foi avaliado']);
                    break;
                }
                
                // Criar avaliação
                $reviewData = [
                    'appointment_id' => $data['appointment_id'],
                    'client_id' => $user['id'],
                    'barber_id' => $data['barber_id'],
                    'rating' => $data['rating'],
                    'comment' => $data['comment'] ?? null
                ];
                
                $id = $reviewModel->create($reviewData);
                
                // Atualizar média do barbeiro
                $barberModel->updateRating($data['barber_id']);
                
                // Obter barbeiro para notificação
                $barber = $barberModel->findById($data['barber_id']);
                
                // Criar notificação para o barbeiro
                $notificationModel->create([
                    'user_id' => $barber['user_id'],
                    'type' => 'new_review',
                    'title' => 'Nova Avaliação',
                    'message' => "Você recebeu uma nova avaliação: {$data['rating']} estrelas!"
                ]);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Avaliação enviada com sucesso'
                ]);
            }
            break;
        
        case 'list':
            // Listar avaliações do barbeiro
            if ($method === 'GET') {
                $barberId = $_GET['barber_id'] ?? null;
                
                if (!$barberId) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'ID do barbeiro não fornecido']);
                    break;
                }
                
                $reviews = $reviewModel->listByBarber($barberId);
                
                echo json_encode([
                    'success' => true,
                    'reviews' => $reviews
                ]);
            }
            break;
        
        case 'check':
            // Verificar se pode avaliar
            if ($method === 'GET') {
                Auth::requireAuth();
                
                $appointmentId = $_GET['appointment_id'] ?? null;
                
                if (!$appointmentId) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'ID do agendamento não fornecido']);
                    break;
                }
                
                $hasReview = $reviewModel->hasReview($appointmentId);
                
                echo json_encode([
                    'success' => true,
                    'can_review' => !$hasReview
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
