<?php 
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: signIn.php");
    exit();
}

require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../controllers/UserController.php';

$userController = new UserController();
$userID = $_SESSION['user_id'];
$profile = $userController->fetchUserProfile($userID);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BSU Cart | My Account</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/pages.css">

  <style>
    body { 
        font-family: 'Poppins', sans-serif; 
        background: #f6f6f6; 
    }
    .section-card { 
        background: white; 
        border-radius: 12px; 
        padding: 30px; 
        margin-bottom: 20px; 
        box-shadow: 0 2px 6px rgba(0,0,0,0.05); 
    }
    .profile-pic { 
        width: 110px; 
        height: 110px; 
        border-radius: 50%; 
        object-fit: cover; 
        border: 3px solid #b10000; 
        box-shadow: 0 3px 10px rgba(0,0,0,0.15); 
    }
    body { 
        background: linear-gradient(135deg, #f9ecec, #ffffff); 
    }
    .main-container {
        margin-top: 100px !important;
        margin-bottom: 100px !important;
    }
    
  </style>
</head>

<body>
<?php include "includes/topnavbar.php" ?>

<main class="py-4">
    <div class="container col-md-10 col-lg-9 main-container">

        <!-- ONE SINGLE CONTAINER -->
        <div class="section-card">
            <div class="row">
                <!-- BACK -->
                <a href="homepage.php" 
                    class="d-inline-flex align-items-center mb-3"
                    style="color:#6c757d; font-weight:500; font-size:0.95rem; text-decoration:none;">
                        <i class="bi bi-chevron-left" style="font-size: 1.1rem; margin-top: 1px;"></i>
                        <span class="ms-1" style="letter-spacing:0.5px;">BACK</span>
                </a>
                <!-- LEFT SIDE -->
                <div class="col-md-4 text-center">
                    <!-- Profile Picture -->
                    <img src="assets/images/img_placeholder.jpg"
                        class="rounded-circle border border-danger"
                        style="width:170px; height:170px; object-fit:cover;">
                    <!-- Name -->
                    <h6 class="fw-bold mt-3 mb-0">
                        <?= htmlspecialchars($profile['data']['profile_firstname']) ?>
                        <?= htmlspecialchars($profile['data']['profile_lastname']) ?>
                    </h6>
                    <!-- Email -->
                    <p class="text-muted mb-3"><?= htmlspecialchars($profile['data']['user_email']) ?></p>
                    <!-- Edit Button -->
                    <button class="btn btn-danger px-4">
                        <i class="bi bi-pencil-square"></i> Edit Profile
                    </button>
                </div>

                <!-- RIGHT SIDE -->
                <div class="col-md-8">

                    <h4 class="fw-bold mb-4">
                        <i class="bi bi-person-circle text-danger"></i> My Account
                    </h4>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">First Name</label>
                            <input class="form-control bg-light"
                                   value="<?= htmlspecialchars($profile['data']['profile_firstname']) ?>"
                                   disabled>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Last Name</label>
                            <input class="form-control bg-light"
                                   value="<?= htmlspecialchars($profile['data']['profile_lastname']) ?>"
                                   disabled>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Mobile Number</label>
                            <input class="form-control bg-light"
                                   value="<?= htmlspecialchars($profile['data']['profile_number']) ?>"
                                   disabled>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input class="form-control bg-light"
                                   value="<?= htmlspecialchars($profile['data']['user_email']) ?>"
                                   disabled>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">SR-Code</label>
                            <input class="form-control bg-light"
                                   value="<?= htmlspecialchars($profile['data']['profile_srcode']) ?>"
                                   disabled>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</main>



<?php include "includes/botnavbar.php" ?>
<footer class="footer text-white mt-auto d-flex justify-content-center align-items-center">
  <p class="mb-0">&copy; 2025 BSU Cart. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
