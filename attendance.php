<?php
require_once "database.php";

class Attendance {
    private $conn;
    private $table = "attendance";

    public $student_id;
    public $date;
    public $status;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function mark() {
        $query = "INSERT INTO " . $this->table . " 
                  (student_id, date, status) 
                  VALUES (:student_id, :date, :status)
                  ON DUPLICATE KEY UPDATE status = :status";
        
        $stmt = $this->conn->prepare($query);

        $this->student_id = htmlspecialchars(strip_tags($this->student_id));
        $this->date = htmlspecialchars(strip_tags($this->date));
        $this->status = htmlspecialchars(strip_tags($this->status));

        $stmt->bindParam(":student_id", $this->student_id);
        $stmt->bindParam(":date", $this->date);
        $stmt->bindParam(":status", $this->status);

        return $stmt->execute();
    }

    public function getByDate($date) {
        $query = "SELECT s.name, s.student_id, a.status 
                  FROM students s 
                  LEFT JOIN attendance a ON s.student_id = a.student_id AND a.date = :date
                  ORDER BY s.name";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":date", $date);
        $stmt->execute();
        return $stmt;
    }
}
?>