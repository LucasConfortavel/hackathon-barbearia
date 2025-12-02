<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Model de Log de Atividades
 */
class ActivityLog {
    private $db;
    private $table = 'activity_logs';
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Registrar log
     */
    public function log($data) {
        try {
            $sql = "INSERT INTO {$this->table} (user_id, action, entity_type, entity_id, description, ip_address, user_agent) 
                    VALUES (:user_id, :action, :entity_type, :entity_id, :description, :ip_address, :user_agent)";
            
            $stmt = $this->db->prepare($sql);
            
            $stmt->bindValue(':user_id', $data['user_id'] ?? null, PDO::PARAM_INT);
            $stmt->bindValue(':action', $data['action']);
            $stmt->bindValue(':entity_type', $data['entity_type'] ?? null);
            $stmt->bindValue(':entity_id', $data['entity_id'] ?? null, PDO::PARAM_INT);
            $stmt->bindValue(':description', $data['description'] ?? null);
            $stmt->bindValue(':ip_address', $_SERVER['REMOTE_ADDR'] ?? null);
            $stmt->bindValue(':user_agent', $_SERVER['HTTP_USER_AGENT'] ?? null);
            
            return $stmt->execute();
            
        } catch(PDOException $e) {
            error_log("ActivityLog Log Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Listar logs
     */
    public function listAll($filters = [], $limit = 100) {
        try {
            $sql = "SELECT l.*, u.name as user_name, u.email as user_email
                    FROM {$this->table} l
                    LEFT JOIN users u ON l.user_id = u.id
                    WHERE 1=1";
            
            $params = [];
            
            if (!empty($filters['user_id'])) {
                $sql .= " AND l.user_id = :user_id";
                $params[':user_id'] = $filters['user_id'];
            }
            
            if (!empty($filters['action'])) {
                $sql .= " AND l.action = :action";
                $params[':action'] = $filters['action'];
            }
            
            if (!empty($filters['entity_type'])) {
                $sql .= " AND l.entity_type = :entity_type";
                $params[':entity_type'] = $filters['entity_type'];
            }
            
            $sql .= " ORDER BY l.created_at DESC LIMIT :limit";
            
            $stmt = $this->db->prepare($sql);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            
            $stmt->execute();
            
            return $stmt->fetchAll();
            
        } catch(PDOException $e) {
            error_log("ActivityLog ListAll Error: " . $e->getMessage());
            return [];
        }
    }
}
