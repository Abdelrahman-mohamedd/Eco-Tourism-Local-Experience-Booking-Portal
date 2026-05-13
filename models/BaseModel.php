<?php
require_once __DIR__ . '/../controller/DBController.php';

class BaseModel {
    public $db;
    protected $table;

    public function __construct() {
       
        $this->db = DBController::getInstance()->getConnection();
    }
    public function getAll() {
        $sql = "SELECT * FROM " . $this->table;
        return $this->db->query($sql);
    }

   
    public function getById($id) {
        $id = $this->db->real_escape_string($id);
        $sql = "SELECT * FROM " . $this->table . " WHERE id = $id";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_assoc() : null;
    }

  
    public function delete($id) {
        $id = $this->db->real_escape_string($id);
        $sql = "DELETE FROM " . $this->table . " WHERE id = $id";
        return $this->db->query($sql);
    }

  
    public function executeQuery($sql) {
        return $this->db->query($sql);
    }
} 