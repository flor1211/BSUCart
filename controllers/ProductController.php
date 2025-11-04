<?php
    require_once __DIR__  . '/../models/Product.php';

    class ProductController {
        private $productModel; 

        public function __construct() {

            $this->productModel = new Product();

        }

        public function addProduct($postData, $fileData) {
            $name = trim($postData['productName'] ?? '');
            $description = trim($postData['productDescription'] ?? '');
            $category = trim($postData['productCategory'] ?? '');

            if (empty($name) || empty($category)) {
                return ['success' => false, 'message' => 'Product name and category are required.'];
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
                'images' => $images
            ];

            // DEBUG
            // echo "<pre>";
            // echo "Product array being sent to model:\n";
            // print_r($productArray);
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
                
                    return ['success' => true, 'message' => 'Product stocks successfully.'];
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
    }
?>
