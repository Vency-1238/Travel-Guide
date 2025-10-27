<?php
namespace Models;

use Core\Database;
use PDO;

class Booking {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->conn = $this->db->getConnection();
    }

    public function create($data) {
        $sql = "INSERT INTO bookings (user_id, package_id, travel_date, num_travelers, total_cost, status) 
                VALUES (:user_id, :package_id, :travel_date, :num_travelers, :total_cost, :status)";
        
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindParam(':user_id', $data['user_id']);
        $stmt->bindParam(':package_id', $data['package_id']);
        $stmt->bindParam(':travel_date', $data['travel_date']);
        $stmt->bindParam(':num_travelers', $data['num_travelers']);
        $stmt->bindParam(':total_cost', $data['total_cost']);
        $stmt->bindParam(':status', $data['status']);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        
        return false;
    }

    public function getByUserId($userId) {
        $sql = "SELECT b.*, p.title as package_title, p.destination, p.main_image_url 
                FROM bookings b 
                INNER JOIN packages p ON b.package_id = p.id 
                WHERE b.user_id = :user_id 
                ORDER BY b.booked_at DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT b.*, p.title as package_title, p.destination, p.main_image_url, u.name as user_name, u.email as user_email 
                FROM bookings b 
                INNER JOIN packages p ON b.package_id = p.id 
                INNER JOIN users u ON b.user_id = u.id 
                WHERE b.id = :id 
                LIMIT 1";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAll($status = null) {
        $sql = "SELECT b.*, p.title as package_title, p.destination, p.main_image_url, u.name as user_name, u.email as user_email 
                FROM bookings b 
                INNER JOIN packages p ON b.package_id = p.id 
                INNER JOIN users u ON b.user_id = u.id";
        
        if ($status) {
            $sql .= " WHERE b.status = :status";
        }
        
        $sql .= " ORDER BY b.booked_at DESC";
        
        $stmt = $this->conn->prepare($sql);
        
        if ($status) {
            $stmt->bindParam(':status', $status);
        }
        
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status) {
        $sql = "UPDATE bookings SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':status', $status);
        
        return $stmt->execute();
    }

    public function getTotalCount() {
        $sql = "SELECT COUNT(*) as count FROM bookings";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result['count'];
    }

    public function getTotalRevenue() {
        $sql = "SELECT SUM(total_cost) as revenue FROM bookings WHERE status != 'Canceled'";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result['revenue'] ?? 0;
    }
}
