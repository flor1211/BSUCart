<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <title>BSU Cart | Categories</title>
    
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icon CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/admin/admin.css">

    <!-- Google Fonts Icons-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />

    <!-- TinyMCE CDN -->
    <script src="https://cdn.tiny.cloud/1/9y9sgvu4boelofvul63l2fknzx3njz1zgcwzz9dcygqenqmf/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>


    <style>
        .content {
            background-color: var(--bs-light);
            min-height: calc(100vh - 60px);
        }
        
    </style>

</head>

<body>

    <div class="layout">

        <!-- Sidebar -->
        <?php include "includes/sidebar.php" ?>

        <main class="main-content">
            <div class="page-header d-flex align-items-center">
                <button class="sidebar-menu-button me-2">
                    <span class="material-symbols-rounded">menu</span>
                </button>
                <h1 class="mb-0">Categories</h1>

                <div class="ms-auto d-flex align-items-center gap-2">
                    <button class="btn btn-outline-dark btn-sm">
                        <i class="bi bi-download"></i><span><strong> Import</strong></span> 
                    </button>
                    <button class="btn btn-outline-dark btn-sm">
                        <i class="bi bi-upload"></i><span><strong> Export</strong></span> 
                    </button>
                    <div class="vr mx-2"></div>
                    <button class="btn btn-danger btn-sm " data-bs-toggle="modal" data-bs-target="#addProductModal">
                        <i class="bi bi-plus-lg"></i><span> Add Categories</span>
                    </button>
                </div>
            </div>

            <div class="content">
                <div class="container-fluid">
                    <p class="text-white">This is inside the content area.</p>
                </div>
            </div>


            
        </main>

    </div>


    <!-- Modals -->
    <?php include "modal/manageProduct.php" ?>
    <?php include "modal/manageCategory.php" ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="../assets/js/admin.js"></script>
</body>
</html>
