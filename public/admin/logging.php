<?php
    session_start();

    include "includes/session.php";
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <title>BSU Cart | Products</title>
    
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icon CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/staff/newstaff.css">

    <!-- Google Fonts Icons-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />

    <!-- TinyMCE CDN -->
    <script src="https://cdn.tiny.cloud/1/9y9sgvu4boelofvul63l2fknzx3njz1zgcwzz9dcygqenqmf/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">

    <style>
        .main-content {
            margin-top: 70px;
            padding: 1.5rem;
            background: #ffffffff;
            min-height: calc(100vh - 70px);
            transition: all 0.3s ease;
        }

        .content {
            background: #ffffffff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
    </style>

</head>

<body>

    <!-- Sidebar -->
    <?php include "includes/sidebar.php" ?>

    <header>
        <div class="menu-toggle">
            <label for="sidebar-toggle">
                <i class="bi bi-list"></i>
            </label>
        </div>

        <div class="header-icons">
            <i class="bi bi-search"></i>
            <i class="bi bi-bookmark"></i>
            <i class="bi bi-envelope"></i>
        </div>
    </header>


    <main class="main-content">
        <div class="content">
            <h1>Dashboard</h1>
            <p>This is where your main page content will appear.</p>
        </div>
    </main>
    
    <label for="sidebar-toggle" class="overlay"></label>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/bsucart/public/assets/js/admin.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>  


    <?php include __DIR__ . '/../../config/alerts.php'; ?>
</body>
</html>
