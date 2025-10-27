<?php
namespace Models;

use Core\Database;
use PDO;

class Package {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->conn = $this->db->getConnection();
    }

    public function getAll($search = null) {
        $sql = "SELECT * FROM packages";
        
        if ($search) {
            $sql .= " WHERE destination LIKE :search OR title LIKE :search";
        }
        
        $sql .= " ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($sql);
        
        if ($search) {
            $searchParam = "%{$search}%";
            $stmt->bindParam(':search', $searchParam);
        }
        
        $stmt->execute();
        $packages = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get gallery images for each package
        foreach ($packages as &$package) {
            $package['gallery'] = $this->getGalleryImages($package['id']);
        }
        
        return $packages;
    }

    public function getFeatured() {
        $sql = "SELECT * FROM packages WHERE is_featured = 1 ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $packages = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Get gallery images for each package
        foreach ($packages as &$package) {
            $package['gallery'] = $this->getGalleryImages($package['id']);
        }
        
        return $packages;
    }

    public function getById($id) {
        $sql = "SELECT * FROM packages WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        $package = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($package) {
            $package['gallery'] = $this->getGalleryImages($package['id']);
        }
        
        return $package;
    }

    public function create($data) {
        $sql = "INSERT INTO packages (title, destination, description, price, duration_days, main_image_url, is_featured) 
                VALUES (:title, :destination, :description, :price, :duration_days, :main_image_url, :is_featured)";
        
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':destination', $data['destination']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':price', $data['price']);
        $stmt->bindParam(':duration_days', $data['duration_days']);
        $stmt->bindParam(':main_image_url', $data['main_image_url']);
        $stmt->bindParam(':is_featured', $data['is_featured']);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        
        return false;
    }

    public function update($id, $data) {
        $sql = "UPDATE packages SET 
                title = :title, 
                destination = :destination, 
                description = :description, 
                price = :price, 
                duration_days = :duration_days, 
                main_image_url = :main_image_url, 
                is_featured = :is_featured 
                WHERE id = :id";
        
        $stmt = $this->conn->prepare($sql);
        
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':destination', $data['destination']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':price', $data['price']);
        $stmt->bindParam(':duration_days', $data['duration_days']);
        $stmt->bindParam(':main_image_url', $data['main_image_url']);
        $stmt->bindParam(':is_featured', $data['is_featured']);
        
        return $stmt->execute();
    }

    public function delete($id) {
        $sql = "DELETE FROM packages WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    public function getGalleryImages($packageId) {
        $sql = "SELECT * FROM package_gallery WHERE package_id = :package_id ORDER BY id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':package_id', $packageId);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addGalleryImage($packageId, $imageUrl) {
        $sql = "INSERT INTO package_gallery (package_id, image_url) VALUES (:package_id, :image_url)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':package_id', $packageId);
        $stmt->bindParam(':image_url', $imageUrl);
        
        return $stmt->execute();
    }

    public function getTotalCount() {
        $sql = "SELECT COUNT(*) as count FROM packages";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result['count'];
    }
}
