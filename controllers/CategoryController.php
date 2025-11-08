<?php
    require_once __DIR__  . '/../models/Category.php';

   class CategoryController {
        private $categoryModel; 

        public function __construct()
        {
            $this->categoryModel = new Category();
        }

        public function addCategory($name, $imageFile){

            // Add Category

            $name = trim($name);
            if(empty($name) || !$imageFile){
                return ['success' => false, 'message' => 'Invalid input'];
            }

            // Check duplicate
            $notExist = $this->categoryModel->findCategory($name);
            if(!$notExist){
                return ['success' => false, 'message' => 'Category already exists'];
            }

            $imageData = file_get_contents($imageFile['tmp_name']);
            try {
                $result = $this->categoryModel->createCategory($name, $imageData);
                if ($result) {
                    return ['success' => true, 'message' => 'Successfully added.'];
                } else {
                    return ['success' => false, 'message' => 'An error occured. Try again!'];
                }

            } catch (Exception $e) {
                // Error
                return ['success' => false, 'message' => 'An error occured. ' . $e->getMessage()];
            }

        }

        public function updateCategory($id, $name){

            if (empty($id) || empty($name)) {
                return ['success' => false, 'message' => 'Category name and image are required.'];
            }

            try {
                $result = $this->categoryModel->updateCategory($id, $name);

                if ($result){
                    return ['success' => true, 'message' => 'Category updated successfully.'];
                } else {
                    return ['success' => false, 'message' => 'An error occurred. '];
                }   
            } catch (Exception $e) {
                // Error
                return ['success' => false, 'message' => 'An error occured. ' . $e->getMessage()];
            }
     

        }

        public function fetchCategories(){
            // fetch all categories
            $categories = $this->categoryModel->getAllCategories();

            if (!$categories){
                return ['success' => false, 'message' => 'There is no categories available.'];
            }

            return ['success' => true, 'data' => $categories]; 
            
        }

        
        public function fetchCategorieswithImage(){
            // fetch all categories with image
            $categories = $this->categoryModel->getAllCategorieswithImage();

            if (!$categories){
                return ['success' => false, 'message' => 'There is no categories available.'];
            }

            return ['success' => true, 'data' => $categories]; 
            
        }
        
        public function fetchAdminCategories(){
            $categories = $this->categoryModel->getAdminCategories();

            if (!$categories) {
                return ['success' => false, 'message' => 'There is no categories available.'];
            }

            return ['success' => true, 'data' => $categories];
        }

        public function fetchCategorybyId($id){
            // fetch category
            $category = $this->categoryModel->getCategorybyId($id);

            if (!$category){
                return ['success' => false, 'message' => 'Category not found.'];
            }

            return ['success' => true, 'data' => $category]; 
            
        }

   }

?>