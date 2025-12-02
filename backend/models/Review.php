<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Model de Avaliação
 */
class Review {
    private $db;
    private $table = 'reviews';
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Criar avaliação
     */
    public function create($data) {
        try {
            $sql = "INSERT INTO {$this->table} (appointment_id, client_id, barber_id, rating, comment) 
                    VALUES (:appointment_id, :client_id, :barber_id, :rating, :comment)";
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->bindValue(':appointment_id', $data['appointment_id'], PDO::PARAM_INT);
            $stmt->bindValue(':client_id', $data['client_id'], PDO::PARAM_INT);
            $stmt->bindValue(':barber_id', $data['barber_id'], PDO::PARAM_INT);
            $stmt->bindValue(':rating', $data['rating'], PDO::PARAM_INT);
            $stmt->bindValue(':comment', $data['comment'] ?? null);
            
            $stmt->execute();
            
            return $this->db->lastInsertId();
            
        } catch(PDOException $e) {
            error_log("Review Create Error: " . $e->getMessage());
            throw new Exception("Erro ao criar avaliação");
        }
    }
    
    /**
     * Buscar avaliação por appointment_id
     */
    public function findByAppointment($appointmentId) {
        try {
            $sql = "SELECT r.*, c.name as client_name, c.avatar as client_avatar
                    FROM {$this->table} r
                    JOIN users c ON r.client_id = c.id
                    WHERE r.appointment_id = :appointment_id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':appointment_id', $appointmentId, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch();
            
        } catch(PDOException $e) {
            error_log("Review FindByAppointment Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Listar avaliações do barbeiro
     */
    public function listByBarber($barberId) {
        try {
            $sql = "SELECT r.*, c.name as client_name, c.avatar as client_avatar
                    FROM {$this->table} r
                    JOIN users c ON r.client_id = c.id
                    WHERE r.barber_id = :barber_id
                    ORDER BY r.created_at DESC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':barber_id', $barberId, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch(PDOException $e) {
            error_log("Review ListByBarber Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Verificar se já existe avaliação para o agendamento
     */
    public function hasReview($appointmentId) {
        try {
            $sql = "SELECT COUNT(*) FROM {$this->table} WHERE appointment_id = :appointment_id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':appointment_id', $appointmentId, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchColumn() > 0;
            
        } catch(PDOException $e) {
            error_log("Review HasReview Error: " . $e->getMessage());
            return false;
        }
    }
}
