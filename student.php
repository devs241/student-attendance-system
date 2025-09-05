<?php
require_once "database.php";

class Student {
    private $conn;
    private $table = "students";

    public $id;
    public $name;
    public $student_id;
    public $status;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function add() {
        $query = "INSERT INTO " . $this->table . " (name, student_id, status) VALUES (:name, :student_id, :status)";
        $stmt = $this->conn->prepare($query);

        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->student_id = htmlspecialchars(strip_tags($this->student_id));
        $this->status = htmlspecialchars(strip_tags($this->status));

        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":student_id", $this->student_id);
        $stmt->bindParam(":status", $this->status);

        return $stmt->execute();
    }

    public function getActive() {
        $query = "SELECT * FROM " . $this->table . " WHERE status = 'Active' ORDER BY name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>