<?php
    require_once __DIR__ . '/../config/database.php';


    class Product {
        private $conn;

        public function __construct()
        {
            $db = new Database();
            $this->conn = $db->getConnection();
        }

        public function createProduct($product) {
            try {
                // Encode the entire product array as JSON
                $productJSON = json_encode($product);
                $stmt = $this->conn->prepare("CALL createProduct(:productJSON)");
                $stmt->bindParam(':productJSON', $productJSON, PDO::PARAM_STR);
                $stmt->execute();

                $stmt->closeCursor();

                return true;
            } catch (Exception $e) {
                error_log($e->getMessage());
                return false;
            }
        }

        public function updateProductStockCheckout ($items){
            try {
                // Encode the entire product array as JSON
                $productJSON = json_encode($items);
                $stmt = $this->conn->prepare("CALL updateProductStockCheckout(:productJSON)");
                $stmt->bindParam(':productJSON', $productJSON, PDO::PARAM_STR);
                $stmt->execute();

                $stmt->closeCursor();

                return true;
            } catch (Exception $e) {
                error_log($e->getMessage());
                return false;
            }
        }

        public function getProductbyId($id){
            $stmt = $this->conn->prepare("CALL getProductbyId(?)");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }

        public function getProductImagebyId($id){
            $stmt = $this->conn->prepare("CALL getProductImagebyId(?)");
            $stmt->execute([$id]);
            $images = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
            return [
                    'success' => !empty($images),
                    'data' => $images
                    ];
        }

        public function getProductVariationsbyId($id){
            $stmt = $this->conn->prepare("CALL getProductVariationsbyId(?)");
            $stmt->execute([$id]);
            $variation = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
            return $variation;
        }

        public function getProductVariationInfobyId($id){
            $stmt = $this->conn->prepare("CALL getProductVariationInfobyId(?)");
            $stmt->execute([$id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
            return $product;
        }


        public function getProductsperCategory(){
            $stmt = $this->conn->prepare("CALL getProductsperCategory()");
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
            return $data;
        }

        public function getAdminProducts(){
            $stmt = $this->conn->prepare("CALL getAdminProducts()");
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: null;
            return $data;
        }
    }

?>