<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Model de Usuário
 * Gerencia todas as operações relacionadas a usuários
 */
class User {
    private $db;
    private $table = 'users';
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Criar novo usuário
     */
    public function create($data) {
        try {
            $sql = "INSERT INTO {$this->table} (name, email, password, role, phone, avatar) 
                    VALUES (:name, :email, :password, :role, :phone, :avatar)";
            
            $stmt = $this->db->prepare($sql);
            
            $hashedPassword = password_hash($data['password'], PASSWORD_HASH_ALGO, ['cost' => PASSWORD_HASH_COST]);
            
            $stmt->bindValue(':name', $data['name']);
            $stmt->bindValue(':email', $data['email']);
            $stmt->bindValue(':password', $hashedPassword);
            $stmt->bindValue(':role', $data['role'] ?? 'client');
            $stmt->bindValue(':phone', $data['phone'] ?? null);
            $stmt->bindValue(':avatar', $data['avatar'] ?? null);
            
            $stmt->execute();
            
            return $this->db->lastInsertId();
            
        } catch(PDOException $e) {
            error_log("User Create Error: " . $e->getMessage());
            throw new Exception("Erro ao criar usuário");
        }
    }
    
    /**
     * Buscar usuário por email
     */
    public function findByEmail($email) {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE email = :email AND is_active = 1";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':email', $email);
            $stmt->execute();
            
            return $stmt->fetch();
            
        } catch(PDOException $e) {
            error_log("User FindByEmail Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Buscar usuário por ID
     */
    public function findById($id) {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE id = :id AND is_active = 1";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch();
            
        } catch(PDOException $e) {
            error_log("User FindById Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Atualizar usuário
     */
    public function update($id, $data) {
        try {
            $fields = [];
            $params = [':id' => $id];
            
            foreach ($data as $key => $value) {
                if ($key !== 'id' && $key !== 'password') {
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
            error_log("User Update Error: " . $e->getMessage());
            throw new Exception("Erro ao atualizar usuário");
        }
    }
    
    /**
     * Atualizar senha
     */
    public function updatePassword($id, $newPassword) {
        try {
            $sql = "UPDATE {$this->table} SET password = :password, updated_at = NOW() WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            
            $hashedPassword = password_hash($newPassword, PASSWORD_HASH_ALGO, ['cost' => PASSWORD_HASH_COST]);
            
            $stmt->bindValue(':password', $hashedPassword);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            
            return $stmt->execute();
            
        } catch(PDOException $e) {
            error_log("User UpdatePassword Error: " . $e->getMessage());
            throw new Exception("Erro ao atualizar senha");
        }
    }
    
    /**
     * Listar todos os usuários por role
     */
    public function listByRole($role) {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE role = :role AND is_active = 1 ORDER BY name ASC";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':role', $role);
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch(PDOException $e) {
            error_log("User ListByRole Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Listar todos os usuários
     */
    public function listAll() {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY created_at DESC";
            $stmt = $this->db->query($sql);
            
            return $stmt->fetchAll();
            
        } catch(PDOException $e) {
            error_log("User ListAll Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Desativar usuário (soft delete)
     */
    public function deactivate($id) {
        try {
            $sql = "UPDATE {$this->table} SET is_active = 0, updated_at = NOW() WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            
            return $stmt->execute();
            
        } catch(PDOException $e) {
            error_log("User Deactivate Error: " . $e->getMessage());
            throw new Exception("Erro ao desativar usuário");
        }
    }
    
    /**
     * Verificar se email já existe
     */
    public function emailExists($email, $excludeId = null) {
        try {
            $sql = "SELECT COUNT(*) FROM {$this->table} WHERE email = :email";
            
            if ($excludeId) {
                $sql .= " AND id != :id";
            }
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':email', $email);
            
            if ($excludeId) {
                $stmt->bindValue(':id', $excludeId, PDO::PARAM_INT);
            }
            
            $stmt->execute();
            
            return $stmt->fetchColumn() > 0;
            
        } catch(PDOException $e) {
            error_log("User EmailExists Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Verificar senha
     */
    public function verifyPassword($plainPassword, $hashedPassword) {
        return password_verify($plainPassword, $hashedPassword);
    }
}
