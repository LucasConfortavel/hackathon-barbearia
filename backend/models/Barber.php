<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Model de Barbeiro
 */
class Barber {
    private $db;
    private $table = 'barbers';
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Criar perfil de barbeiro
     */
    public function create($data) {
        try {
            $sql = "INSERT INTO {$this->table} (user_id, specialties, bio, experience_years, is_available) 
                    VALUES (:user_id, :specialties, :bio, :experience_years, :is_available)";
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->bindValue(':user_id', $data['user_id'], PDO::PARAM_INT);
            $stmt->bindValue(':specialties', $data['specialties'] ?? null);
            $stmt->bindValue(':bio', $data['bio'] ?? null);
            $stmt->bindValue(':experience_years', $data['experience_years'] ?? 0, PDO::PARAM_INT);
            $stmt->bindValue(':is_available', $data['is_available'] ?? 1, PDO::PARAM_INT);
            
            $stmt->execute();
            
            return $this->db->lastInsertId();
            
        } catch(PDOException $e) {
            error_log("Barber Create Error: " . $e->getMessage());
            throw new Exception("Erro ao criar perfil de barbeiro");
        }
    }
    
    /**
     * Buscar barbeiro por user_id
     */
    public function findByUserId($userId) {
        try {
            $sql = "SELECT b.*, u.name, u.email, u.phone, u.avatar 
                    FROM {$this->table} b
                    JOIN users u ON b.user_id = u.id
                    WHERE b.user_id = :user_id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch();
            
        } catch(PDOException $e) {
            error_log("Barber FindByUserId Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Buscar barbeiro por ID
     */
    public function findById($id) {
        try {
            $sql = "SELECT b.*, u.name, u.email, u.phone, u.avatar 
                    FROM {$this->table} b
                    JOIN users u ON b.user_id = u.id
                    WHERE b.id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch();
            
        } catch(PDOException $e) {
            error_log("Barber FindById Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Listar todos os barbeiros
     */
    public function listAll() {
        try {
            $sql = "SELECT b.*, u.name, u.email, u.phone, u.avatar 
                    FROM {$this->table} b
                    JOIN users u ON b.user_id = u.id
                    WHERE u.is_active = 1
                    ORDER BY b.average_rating DESC, u.name ASC";
            
            $stmt = $this->db->query($sql);
            
            return $stmt->fetchAll();
            
        } catch(PDOException $e) {
            error_log("Barber ListAll Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Listar barbeiros disponíveis
     */
    public function listAvailable() {
        try {
            $sql = "SELECT b.*, u.name, u.email, u.phone, u.avatar 
                    FROM {$this->table} b
                    JOIN users u ON b.user_id = u.id
                    WHERE b.is_available = 1 AND u.is_active = 1
                    ORDER BY b.average_rating DESC, u.name ASC";
            
            $stmt = $this->db->query($sql);
            
            return $stmt->fetchAll();
            
        } catch(PDOException $e) {
            error_log("Barber ListAvailable Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Atualizar barbeiro
     */
    public function update($id, $data) {
        try {
            $fields = [];
            $params = [':id' => $id];
            
            foreach ($data as $key => $value) {
                if ($key !== 'id' && $key !== 'user_id') {
                    $fields[] = "$key = :$key";
                    $params[":$key"] = $value;
                }
            }
            
            if (empty($fields)) {
                return true;
            }
            
            $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            return $stmt->execute();
            
        } catch(PDOException $e) {
            error_log("Barber Update Error: " . $e->getMessage());
            throw new Exception("Erro ao atualizar barbeiro");
        }
    }
    
    /**
     * Atualizar avaliação média
     */
    public function updateRating($barberId) {
        try {
            $sql = "UPDATE {$this->table} b
                    SET b.average_rating = (
                        SELECT COALESCE(AVG(r.rating), 0)
                        FROM reviews r
                        WHERE r.barber_id = b.id
                    ),
                    b.total_ratings = (
                        SELECT COUNT(*)
                        FROM reviews r
                        WHERE r.barber_id = b.id
                    )
                    WHERE b.id = :barber_id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':barber_id', $barberId, PDO::PARAM_INT);
            
            return $stmt->execute();
            
        } catch(PDOException $e) {
            error_log("Barber UpdateRating Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Obter estatísticas do barbeiro
     */
    public function getStats($barberId) {
        try {
            $sql = "SELECT * FROM barber_stats WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id', $barberId, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch();
            
        } catch(PDOException $e) {
            error_log("Barber GetStats Error: " . $e->getMessage());
            return false;
        }
    }
}
