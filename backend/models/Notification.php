<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Model de Notificação
 */
class Notification {
    private $db;
    private $table = 'notifications';
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Criar notificação
     */
    public function create($data) {
        try {
            $sql = "INSERT INTO {$this->table} (user_id, type, title, message) 
                    VALUES (:user_id, :type, :title, :message)";
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->bindValue(':user_id', $data['user_id'], PDO::PARAM_INT);
            $stmt->bindValue(':type', $data['type']);
            $stmt->bindValue(':title', $data['title']);
            $stmt->bindValue(':message', $data['message']);
            
            $stmt->execute();
            
            return $this->db->lastInsertId();
            
        } catch(PDOException $e) {
            error_log("Notification Create Error: " . $e->getMessage());
            throw new Exception("Erro ao criar notificação");
        }
    }
    
    /**
     * Listar notificações do usuário
     */
    public function listByUser($userId, $unreadOnly = false) {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE user_id = :user_id";
            
            if ($unreadOnly) {
                $sql .= " AND is_read = 0";
            }
            
            $sql .= " ORDER BY created_at DESC LIMIT 50";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch(PDOException $e) {
            error_log("Notification ListByUser Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Marcar como lida
     */
    public function markAsRead($id) {
        try {
            $sql = "UPDATE {$this->table} SET is_read = 1 WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            
            return $stmt->execute();
            
        } catch(PDOException $e) {
            error_log("Notification MarkAsRead Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Marcar todas como lidas
     */
    public function markAllAsRead($userId) {
        try {
            $sql = "UPDATE {$this->table} SET is_read = 1 WHERE user_id = :user_id AND is_read = 0";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
            
            return $stmt->execute();
            
        } catch(PDOException $e) {
            error_log("Notification MarkAllAsRead Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Contar não lidas
     */
    public function countUnread($userId) {
        try {
            $sql = "SELECT COUNT(*) FROM {$this->table} WHERE user_id = :user_id AND is_read = 0";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchColumn();
            
        } catch(PDOException $e) {
            error_log("Notification CountUnread Error: " . $e->getMessage());
            return 0;
        }
    }
}
