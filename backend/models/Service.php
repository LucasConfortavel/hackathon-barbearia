<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Model de Serviço
 */
class Service {
    private $db;
    private $table = 'services';
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Criar serviço
     */
    public function create($data) {
        try {
            $sql = "INSERT INTO {$this->table} (name, description, duration, price, image, is_active) 
                    VALUES (:name, :description, :duration, :price, :image, :is_active)";
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->bindValue(':name', $data['name']);
            $stmt->bindValue(':description', $data['description'] ?? null);
            $stmt->bindValue(':duration', $data['duration'], PDO::PARAM_INT);
            $stmt->bindValue(':price', $data['price']);
            $stmt->bindValue(':image', $data['image'] ?? null);
            $stmt->bindValue(':is_active', $data['is_active'] ?? 1, PDO::PARAM_INT);
            
            $stmt->execute();
            
            return $this->db->lastInsertId();
            
        } catch(PDOException $e) {
            error_log("Service Create Error: " . $e->getMessage());
            throw new Exception("Erro ao criar serviço");
        }
    }
    
    /**
     * Buscar serviço por ID
     */
    public function findById($id) {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch();
            
        } catch(PDOException $e) {
            error_log("Service FindById Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Listar todos os serviços
     */
    public function listAll() {
        try {
            $sql = "SELECT * FROM {$this->table} ORDER BY name ASC";
            $stmt = $this->db->query($sql);
            
            return $stmt->fetchAll();
            
        } catch(PDOException $e) {
            error_log("Service ListAll Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Listar serviços ativos
     */
    public function listActive() {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY name ASC";
            $stmt = $this->db->query($sql);
            
            return $stmt->fetchAll();
            
        } catch(PDOException $e) {
            error_log("Service ListActive Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Atualizar serviço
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
            error_log("Service Update Error: " . $e->getMessage());
            throw new Exception("Erro ao atualizar serviço");
        }
    }
    
    /**
     * Deletar serviço
     */
    public function delete($id) {
        try {
            $sql = "DELETE FROM {$this->table} WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            
            return $stmt->execute();
            
        } catch(PDOException $e) {
            error_log("Service Delete Error: " . $e->getMessage());
            throw new Exception("Erro ao deletar serviço");
        }
    }
}
