<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Appointment.php';
require_once __DIR__ . '/../models/Notification.php';
require_once __DIR__ . '/../models/ActivityLog.php';
require_once __DIR__ . '/../middleware/Auth.php';
require_once __DIR__ . '/../middleware/Validator.php';

/**
 * API de Agendamentos
 */

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

$appointmentModel = new Appointment();
$notificationModel = new Notification();
$logModel = new ActivityLog();

try {
    switch ($action) {
        case 'create':
            // Criar agendamento
            if ($method === 'POST') {
                Auth::requireAuth();
                
                $user = Auth::user();
                $data = json_decode(file_get_contents('php://input'), true);
                
                // Validar dados
                $errors = Validator::validate($data, [
                    'barber_id' => ['required', 'numeric'],
                    'service_id' => ['required', 'numeric'],
                    'appointment_date' => ['required', 'date'],
                    'appointment_time' => ['required', 'time']
                ]);
                
                if (!empty($errors)) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Dados inválidos', 'errors' => $errors]);
                    break;
                }
                
                // Verificar disponibilidade
                $serviceModel = new Service();
                $service = $serviceModel->findById($data['service_id']);
                
                $isAvailable = $appointmentModel->checkAvailability(
                    $data['barber_id'],
                    $data['appointment_date'],
                    $data['appointment_time'],
                    $service['duration']
                );
                
                if (!$isAvailable) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Horário não disponível']);
                    break;
                }
                
                // Criar agendamento
                $appointmentData = [
                    'client_id' => $user['id'],
                    'barber_id' => $data['barber_id'],
                    'service_id' => $data['service_id'],
                    'appointment_date' => $data['appointment_date'],
                    'appointment_time' => $data['appointment_time'],
                    'status' => 'confirmed',
                    'notes' => $data['notes'] ?? null
                ];
                
                $id = $appointmentModel->create($appointmentData);
                $appointment = $appointmentModel->findById($id);
                
                // Criar notificação para o cliente
                $notificationModel->create([
                    'user_id' => $user['id'],
                    'type' => 'appointment_confirmed',
                    'title' => 'Agendamento Confirmado',
                    'message' => "Seu agendamento para {$appointment['appointment_date']} às {$appointment['appointment_time']} foi confirmado!"
                ]);
                
                // Registrar log
                $logModel->log([
                    'user_id' => $user['id'],
                    'action' => 'create_appointment',
                    'entity_type' => 'appointment',
                    'entity_id' => $id,
                    'description' => 'Cliente criou novo agendamento'
                ]);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Agendamento criado com sucesso',
                    'appointment' => $appointment
                ]);
            }
            break;
        
        case 'list':
            // Listar agendamentos
            if ($method === 'GET') {
                Auth::requireAuth();
                
                $user = Auth::user();
                $appointments = [];
                
                if ($user['role'] === 'client') {
                    $appointments = $appointmentModel->listByClient($user['id']);
                } elseif ($user['role'] === 'barber') {
                    $barberModel = new Barber();
                    $barber = $barberModel->findByUserId($user['id']);
                    $date = $_GET['date'] ?? null;
                    $appointments = $appointmentModel->listByBarber($barber['id'], $date);
                } elseif ($user['role'] === 'admin') {
                    $filters = [
                        'status' => $_GET['status'] ?? null,
                        'date_from' => $_GET['date_from'] ?? null,
                        'date_to' => $_GET['date_to'] ?? null
                    ];
                    $appointments = $appointmentModel->listAll($filters);
                }
                
                echo json_encode([
                    'success' => true,
                    'appointments' => $appointments
                ]);
            }
            break;
        
        case 'get':
            // Obter agendamento por ID
            if ($method === 'GET') {
                Auth::requireAuth();
                
                $id = $_GET['id'] ?? null;
                
                if (!$id) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'ID não fornecido']);
                    break;
                }
                
                $appointment = $appointmentModel->findById($id);
                
                if (!$appointment) {
                    http_response_code(404);
                    echo json_encode(['success' => false, 'message' => 'Agendamento não encontrado']);
                    break;
                }
                
                echo json_encode([
                    'success' => true,
                    'appointment' => $appointment
                ]);
            }
            break;
        
        case 'update':
            // Atualizar agendamento
            if ($method === 'PUT' || $method === 'POST') {
                Auth::requireAuth();
                
                $data = json_decode(file_get_contents('php://input'), true);
                $id = $data['id'] ?? $_GET['id'] ?? null;
                
                if (!$id) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'ID não fornecido']);
                    break;
                }
                
                $appointmentModel->update($id, $data);
                $appointment = $appointmentModel->findById($id);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Agendamento atualizado com sucesso',
                    'appointment' => $appointment
                ]);
            }
            break;
        
        case 'cancel':
            // Cancelar agendamento
            if ($method === 'POST') {
                Auth::requireAuth();
                
                $user = Auth::user();
                $data = json_decode(file_get_contents('php://input'), true);
                $id = $data['id'] ?? $_GET['id'] ?? null;
                $reason = $data['reason'] ?? null;
                
                if (!$id) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'ID não fornecido']);
                    break;
                }
                
                $appointment = $appointmentModel->findById($id);
                
                $appointmentModel->cancel($id, $reason);
                
                // Criar notificação
                $notificationModel->create([
                    'user_id' => $appointment['client_id'],
                    'type' => 'appointment_cancelled',
                    'title' => 'Agendamento Cancelado',
                    'message' => "Seu agendamento foi cancelado. Motivo: " . ($reason ?? 'Não informado')
                ]);
                
                // Registrar log
                $logModel->log([
                    'user_id' => $user['id'],
                    'action' => 'cancel_appointment',
                    'entity_type' => 'appointment',
                    'entity_id' => $id,
                    'description' => 'Agendamento cancelado'
                ]);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Agendamento cancelado com sucesso'
                ]);
            }
            break;
        
        case 'complete':
            // Marcar como concluído (apenas barbeiro)
            if ($method === 'POST') {
                Auth::requireAuth();
                
                $user = Auth::user();
                $id = $_GET['id'] ?? null;
                
                if (!$id) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'ID não fornecido']);
                    break;
                }
                
                $appointmentModel->update($id, ['status' => 'completed']);
                
                // Registrar log
                $logModel->log([
                    'user_id' => $user['id'],
                    'action' => 'complete_appointment',
                    'entity_type' => 'appointment',
                    'entity_id' => $id,
                    'description' => 'Agendamento marcado como concluído'
                ]);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Agendamento concluído'
                ]);
            }
            break;
        
        case 'stats':
            // Estatísticas gerais (apenas admin)
            if ($method === 'GET') {
                Auth::requireAdmin();
                
                $stats = $appointmentModel->getGeneralStats();
                
                echo json_encode([
                    'success' => true,
                    'stats' => $stats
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
