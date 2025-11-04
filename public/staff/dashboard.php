<?php

    session_start();

    require_once '../../config/auth.php';
    checkRole(['staff']);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <title>BSU Cart | Staff</title>

    <link rel="stylesheet" href="../assets/css/staff/staff.css">

    <!-- Google Fonts Icons-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />


    <style>
    
    </style>

</head>

<body>

    <div class="layout">

        <!-- Sidebar -->
        <?php include "includes/sidebar.php" ?>

        <main class="main-content">
            <div class="page-header">
                <button class="sidebar-menu-button">
                <span class="material-symbols-rounded">menu</span>
                </button>
                <h1>Staff Dashboard</h1>
            </div>

            <div>




            </div>
        </main>

    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="../assets/js/admin.js"></script>
</body>
</html>
