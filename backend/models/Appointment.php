<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Model de Agendamento
 */
class Appointment {
    private $db;
    private $table = 'appointments';
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Criar agendamento
     */
    public function create($data) {
        try {
            $sql = "INSERT INTO {$this->table} (client_id, barber_id, service_id, appointment_date, appointment_time, status, notes) 
                    VALUES (:client_id, :barber_id, :service_id, :appointment_date, :appointment_time, :status, :notes)";
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->bindValue(':client_id', $data['client_id'], PDO::PARAM_INT);
            $stmt->bindValue(':barber_id', $data['barber_id'], PDO::PARAM_INT);
            $stmt->bindValue(':service_id', $data['service_id'], PDO::PARAM_INT);
            $stmt->bindValue(':appointment_date', $data['appointment_date']);
            $stmt->bindValue(':appointment_time', $data['appointment_time']);
            $stmt->bindValue(':status', $data['status'] ?? 'pending');
            $stmt->bindValue(':notes', $data['notes'] ?? null);
            
            $stmt->execute();
            
            return $this->db->lastInsertId();
            
        } catch(PDOException $e) {
            error_log("Appointment Create Error: " . $e->getMessage());
            throw new Exception("Erro ao criar agendamento");
        }
    }
    
    /**
     * Buscar agendamento por ID
     */
    public function findById($id) {
        try {
            $sql = "SELECT a.*, 
                    c.name as client_name, c.email as client_email, c.phone as client_phone,
                    u.name as barber_name,
                    s.name as service_name, s.duration, s.price
                    FROM {$this->table} a
                    JOIN users c ON a.client_id = c.id
                    JOIN barbers b ON a.barber_id = b.id
                    JOIN users u ON b.user_id = u.id
                    JOIN services s ON a.service_id = s.id
                    WHERE a.id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch();
            
        } catch(PDOException $e) {
            error_log("Appointment FindById Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Listar agendamentos do cliente
     */
    public function listByClient($clientId) {
        try {
            $sql = "SELECT a.*, 
                    u.name as barber_name, u.avatar as barber_avatar,
                    s.name as service_name, s.duration, s.price
                    FROM {$this->table} a
                    JOIN barbers b ON a.barber_id = b.id
                    JOIN users u ON b.user_id = u.id
                    JOIN services s ON a.service_id = s.id
                    WHERE a.client_id = :client_id
                    ORDER BY a.appointment_date DESC, a.appointment_time DESC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':client_id', $clientId, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch(PDOException $e) {
            error_log("Appointment ListByClient Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Listar agendamentos do barbeiro
     */
    public function listByBarber($barberId, $date = null) {
        try {
            $sql = "SELECT a.*, 
                    c.name as client_name, c.email as client_email, c.phone as client_phone, c.avatar as client_avatar,
                    s.name as service_name, s.duration, s.price
                    FROM {$this->table} a
                    JOIN users c ON a.client_id = c.id
                    JOIN services s ON a.service_id = s.id
                    WHERE a.barber_id = :barber_id";
            
            if ($date) {
                $sql .= " AND a.appointment_date = :date";
            }
            
            $sql .= " ORDER BY a.appointment_date ASC, a.appointment_time ASC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':barber_id', $barberId, PDO::PARAM_INT);
            
            if ($date) {
                $stmt->bindValue(':date', $date);
            }
            
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch(PDOException $e) {
            error_log("Appointment ListByBarber Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Listar todos os agendamentos
     */
    public function listAll($filters = []) {
        try {
            $sql = "SELECT a.*, 
                    c.name as client_name,
                    u.name as barber_name,
                    s.name as service_name, s.price
                    FROM {$this->table} a
                    JOIN users c ON a.client_id = c.id
                    JOIN barbers b ON a.barber_id = b.id
                    JOIN users u ON b.user_id = u.id
                    JOIN services s ON a.service_id = s.id
                    WHERE 1=1";
            
            $params = [];
            
            if (!empty($filters['status'])) {
                $sql .= " AND a.status = :status";
                $params[':status'] = $filters['status'];
            }
            
            if (!empty($filters['date_from'])) {
                $sql .= " AND a.appointment_date >= :date_from";
                $params[':date_from'] = $filters['date_from'];
            }
            
            if (!empty($filters['date_to'])) {
                $sql .= " AND a.appointment_date <= :date_to";
                $params[':date_to'] = $filters['date_to'];
            }
            
            $sql .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC";
            
            $stmt = $this->db->prepare($sql);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch(PDOException $e) {
            error_log("Appointment ListAll Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Atualizar agendamento
     */
    public function update($id, $data) {
        try {
            $fields = [];
            $params = [':id' => $id];
            
            foreach ($data as $key => $value) {
                if ($key !== 'id') {
                    $fields[] = "$key = :$key";
                    $params[":$key"] = $value;
                }
            }
            
            if (empty($fields)) {
                return true;
            }
            
            $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . ", updated_at = NOW() WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            return $stmt->execute();
            
        } catch(PDOException $e) {
            error_log("Appointment Update Error: " . $e->getMessage());
            throw new Exception("Erro ao atualizar agendamento");
        }
    }
    
    /**
     * Verificar disponibilidade
     */
    public function checkAvailability($barberId, $date, $time, $duration, $excludeId = null) {
        try {
            $sql = "SELECT COUNT(*) FROM {$this->table} a
                    JOIN services s ON a.service_id = s.id
                    WHERE a.barber_id = :barber_id 
                    AND a.appointment_date = :date 
                    AND a.status IN ('pending', 'confirmed')
                    AND (
                        (a.appointment_time <= :time AND ADDTIME(a.appointment_time, SEC_TO_TIME(s.duration * 60)) > :time)
                        OR (a.appointment_time < ADDTIME(:time, SEC_TO_TIME(:duration * 60)) AND a.appointment_time >= :time)
                    )";
            
            if ($excludeId) {
                $sql .= " AND a.id != :exclude_id";
            }
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':barber_id', $barberId, PDO::PARAM_INT);
            $stmt->bindValue(':date', $date);
            $stmt->bindValue(':time', $time);
            $stmt->bindValue(':duration', $duration, PDO::PARAM_INT);
            
            if ($excludeId) {
                $stmt->bindValue(':exclude_id', $excludeId, PDO::PARAM_INT);
            }
            
            $stmt->execute();
            
            return $stmt->fetchColumn() == 0;
            
        } catch(PDOException $e) {
            error_log("Appointment CheckAvailability Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Cancelar agendamento
     */
    public function cancel($id, $reason = null) {
        try {
            $sql = "UPDATE {$this->table} 
                    SET status = 'cancelled', 
                        cancellation_reason = :reason,
                        updated_at = NOW() 
                    WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->bindValue(':reason', $reason);
            
            return $stmt->execute();
            
        } catch(PDOException $e) {
            error_log("Appointment Cancel Error: " . $e->getMessage());
            throw new Exception("Erro ao cancelar agendamento");
        }
    }
    
    /**
     * Obter estatísticas gerais
     */
    public function getGeneralStats() {
        try {
            $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
                    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
                    SUM(CASE WHEN status = 'completed' THEN s.price ELSE 0 END) as total_revenue
                    FROM {$this->table} a
                    JOIN services s ON a.service_id = s.id";
            
            $stmt = $this->db->query($sql);
            
            return $stmt->fetch();
            
        } catch(PDOException $e) {
            error_log("Appointment GetGeneralStats Error: " . $e->getMessage());
            return false;
        }
    }
}
