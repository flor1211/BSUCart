<?php
    require_once __DIR__  . '/../models/Product.php';

    class ProductController {
        private $productModel; 

        public function __construct() {

            $this->productModel = new Product();

        }

        public function fetchStudentPicks(){
            $product = $this->productModel->getStudentPicks();

            if (!$product){
                return ['success' => false, 'message' => 'Failed to get student picks.'];
            }

            return ['success' => true, 'data' => $product];
        }



        public function addProduct($postData, $fileData) {

            
            $name = trim($postData['productName'] ?? '');
            $description = trim($postData['productDescription'] ?? '');
            $category = trim($postData['productCategory'] ?? '');

            if (empty($name) || empty($category)) {
                return ['success' => false, 'message' => 'Product name and category are required.'];
            }

            // Check if product exist
            $exist = $this->productModel->checkProductIfExist($name);

            if ($exist){
                return ['success' => false, 'message' => 'Product already exist.'];
            }

            // Variations
            $variations = [];
            if (!empty($postData['variationName'])) {
                foreach ($postData['variationName'] as $i => $vName) {
                    $variations[] = [
                        'name'  => $vName,
                        'price' => $postData['variationPrice'][$i] ?? 0,
                        'stock' => $postData['variationStock'][$i] ?? 0,
                    ];
                }
            }


            // Images to Base64
            $images = [];
            if (!empty($fileData['productImages']['tmp_name'])) {
                for ($i = 0; $i < count($fileData['productImages']['tmp_name']); $i++) {
                    $tmpName = $fileData['productImages']['tmp_name'][$i];
                    $fileName = $fileData['productImages']['name'][$i];
                    $fileType = $fileData['productImages']['type'][$i];

                    if (!empty($tmpName)) {
                        $fileContent = file_get_contents($tmpName);
                        $images[] = [
                            'name' => $fileName,
                            'type' => $fileType,
                            'data' => base64_encode($fileContent)
                        ];
                    }
                }
            }

            $productArray = [
                'name' => $name,
                'description' => $description,
                'category' => $category,
                'variations' => $variations,
                'images' => $images,
                'user_name' => $_SESSION['user_fullname']
            ];

            // DEBUG
            // echo "<pre>";
            // echo "Product array being sent to model:\n";
            // echo json_encode($productArray);
            // echo "</pre>";
            // exit(); 

            try {
                $result = $this->productModel->createProduct($productArray);

                if ($result) {
                    return ['success' => true, 'message' => 'Product added successfully.'];
                } else {
                    return ['success' => false, 'message' => 'Failed to add product.'];
                }

            } catch (Exception $e) {
                return ['success' => false, 'message' => 'An error occurred. ' . $e->getMessage()];
            }
        }

        public function updateProduct($postData) {

            $id = trim($postData['id']);
            $name = trim($postData['name']);
            $description = trim($postData['description']);
            $category = trim($postData['category']);

            if (empty($name) || empty($category)) {
                return ['success' => false, 'message' => 'Product name and category are required.'];
            }

            // Updated Variations
            $updatedVariations = [];
            if (!empty($postData['updatedVariations'])) {
                foreach ($postData['updatedVariations'] as $v) {
                    $updatedVariations[] = [
                        'id' => intval($v['id']),
                        'name'  => trim($v['name']),
                        'price' => floatval($v['price']),
                        'stock' => intval($v['stock']),
                        'onSale' => intval($v['onSale'])
                    ];
                }
            }


            // Variations
            $newVariations = [];
            if (!empty($postData['newVariations'])) {
                foreach ($postData['newVariations'] as $v) {
                    $newVariations[] = [
                        'name'  => trim($v['name']),
                        'price' => floatval($v['price']),
                        'stock' => intval($v['stock'])
                    ];
                }
            }

            $productArray = [
                'id' => $id,
                'name' => $name,
                'description' => $description,
                'category' => $category,
                'updatedVariations' => $updatedVariations,
                'newVariations' => $newVariations,
                // 'images' => $images
            ];

            // DEBUG
            // echo "<pre>";
            // print_r($productArray);
            // echo "</pre>";
            // exit;

            try {
                $result = $this->productModel->updateProduct($productArray);
                return ['success' => true, 'message' => 'Product updated successfully.'];
            } catch (Exception $e) {
                return ['success' => false, 'message' => 'An error occurred. ' . $e->getMessage()];
            }
        }

        public function updateStock($postData){

            $id = trim($postData['id']);
            $name = trim($postData['user_name']);

            // Updated Variations
            $updatedVariations = [];
            if (!empty($postData['updatedVariations'])) {
                foreach ($postData['updatedVariations'] as $v) {
                    $updatedVariations[] = [
                        'id' => intval($v['id']),
                        'stock' => intval($v['stock']),
                        'onSale' => intval($v['onSale'])
                    ];
                }
            }

            $productArray = [
                'id' => $id,
                'updatedVariations' => $updatedVariations,
                'user_name' => $name
            ];

            // DEBUG
            // echo "<pre>";
            // print_r($productArray);
            // echo "</pre>";
            // exit;

            try {
                $result = $this->productModel->updateStock($productArray);
                return ['success' => true, 'message' => 'Product updated successfully.'];
            } catch (Exception $e) {
                return ['success' => false, 'message' => 'An error occurred. ' . $e->getMessage()];
            }
  
        }

        public function updateProductStockCheckout($cartItems){
            foreach ($cartItems['data'] as $item) {
                $items[] = [
                    'product_id' => $item['product_id'],
                    'variation_id' => $item['variation_id'],
                    'quantity'   => $item['quantity']
                ];
            }

            try {
                $result = $this->productModel->updateProductStockCheckout($items);
                if ($result) {
                
                    return ['success' => true, 'message' => 'Product stock update successfully.'];
                } else {
                    return ['success' => false, 'message' => 'Failed to update stocks.'];
                }

            } catch (Exception $e) {
                return ['success' => false, 'message' => 'An error occurred. ' . $e->getMessage()];
            }

        }

        public function fetchProductbyId($id){
            $product = $this->productModel->getProductbyId($id);

            if (!$product){
                return ['success' => false, 'message' => 'Product not exist. Try to search a new one.'];
            }

            return ['success' => true, 'data' => $product];
        }

        public function fetchProductNames($name){
            $result = $this->productModel->getProductNames($name);

            if (!$result){
                return ['success' => false, 'data' => $result];
            }

            return ['success' => true, 'data' => $result];
        }

        public function fetchProductImagebyId($id) {
            $images = $this->productModel->getProductImagebyId($id);

            if (!$images){
                return ['success' => false];
            }

            return ['success' => true, 'data' => $images];
        }

        public function fetchProductVariationsbyId($id){
            $variation = $this->productModel->getProductVariationsbyId($id);

            if (!$variation){
                return ['success' => false, 'message' => 'Product not exist. Try to search a new one.'];
            }

            return ['success' => true, 'data' => $variation];
        }

        public function fetchAdminProductVariationsbyId($id){
            $variation = $this->productModel->getAdminProductVariationsbyId($id);

            if (!$variation){
                return ['success' => false, 'message' => 'Product not exist. Try to search a new one.'];
            }

            return ['success' => true, 'data' => $variation];
        }

        public function fetchProductVariationInfobyId($id){
            $product = $this->productModel->getProductVariationInfobyId($id);

            if (!$product){
                return ['success' => false, 'message' => 'Product not exist.'];
            }

            return ['success' => true, 'data' => $product];
        }

        public function fetchProductperCategory(){
            $products = $this->productModel->getProductsperCategory();

            if (!$products) {
                return ['success' => false, 'message' => 'There is no available product on this category.'];
            }

            return ['success' => true, 'data' => $products];
        }

        public function fetchAdminProducts(){
            $products = $this->productModel->getAdminProducts();

            if (!$products) {
                return ['success' => false, 'message' => 'There is no products available.'];
            }

            return ['success' => true, 'data' => $products];
        }

        public function fetchAdminProductVariations(){
            $variations = $this->productModel->getAdminProductVariations();

            if (!$variations) {
                return ['success' => false, 'message' => 'There is no variations available.'];
            }

            return ['success' => true, 'data' => $variations];
        }

        public function fetchProductDetails($id) {
            $product = $this->productModel->getProductDetails($id);

            if (!$product){
                return ['success' => false, 'message' => 'Product not exist.'];
            }

            return ['success' => true, 'data' => $product];
        }

        // Update
        public function updateVariationStock($id, $newStock){
            try {
                $result = $this->productModel->updateVariationStock($id, $newStock);
                if ($result) {
                
                    return ['success' => true, 'message' => 'Variation stock updated successfully.'];
                } else {
                    return ['success' => false, 'message' => 'Failed to update stocks.'];
                }

            } catch (Exception $e) {
                return ['success' => false, 'message' => 'An error occurred. ' . $e->getMessage()];
            }
        }

        public function updateVariationPrice($id, $newPrice){
            try {
                $result = $this->productModel->updateVariationPrice($id, $newPrice);
                if ($result) {
                
                    return ['success' => true, 'message' => 'Variation price updated successfully.'];
                } else {
                    return ['success' => false, 'message' => 'Failed to update stocks.'];
                }

            } catch (Exception $e) {
                return ['success' => false, 'message' => 'An error occurred. ' . $e->getMessage()];
            }
        }


        public function updateVariationStatus($id, $status){
            try {
                $result = $this->productModel->updateVariationStatus($id, $status);
                if ($result) {
                
                    return ['success' => true, 'message' => 'Variation status updated successfully.'];
                } else {
                    return ['success' => false, 'message' => 'Failed to update status.'];
                }

            } catch (Exception $e) {
                return ['success' => false, 'message' => 'An error occurred. ' . $e->getMessage()];
            }
        }

    }
