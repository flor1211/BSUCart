<?php
    require_once __DIR__ . '/../config/database.php';


    class Category {
        private $conn;

        public function __construct()
        {
            $db = new Database();
            $this->conn = $db->getConnection();
        }

        public function createCategory($name, $image){
            $stmt = $this->conn->prepare("CALL createCategory(?, ?)");
            return $stmt->execute([$name, $image]);
        }

        public function updateCategory($id, $name) {
            $stmt = $this->conn->prepare("CALL updateCategory(?, ?)");
            return $stmt->execute([$id, $name]);
        }

        public function findCategory($name){
            $stmt = $this->conn->prepare("CALL findCategory(?)");
            return $stmt->execute([$name]);
        }

        public function getAllCategories() {
            $stmt = $this->conn->prepare("CALL getAllCategories()");
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result ?: [];
        }

        public function getAllCategorieswithImage() {
            $stmt = $this->conn->prepare("CALL getAllCategorieswithImage()");
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result ?: [];
        }

        public function getAdminCategories(){
            $stmt = $this->conn->prepare("CALL getAdminCategories()");
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
            return $data;
        }

        public function getCategorybyId($id) {
            $stmt = $this->conn->prepare("CALL getCategorybyId(?)");
            $stmt->execute([$id]);
            return $result = $stmt->fetch(PDO::FETCH_ASSOC);
        }


    }

?>