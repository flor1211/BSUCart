<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSU Cart | Home Page</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="assets/css/pages.css">

    <style>
        body {
            background-color: #fafafa;
        }

        .section-card {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.20);

        }

        .order-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .status-dot {
            width: 16px;
            height: 16px;
            background: #00d12b;
            border-radius: 50%;
            display: inline-block;
            margin-right: 10px;
        }

        .title-line {
            border-bottom: 2px solid #dcdcdc;
            margin-bottom: 10px;
        }

        .status-dot {
            width: 36px;
            height: 36px;
            background: #00d12b; /* green circle */
            border-radius: 50%;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            color: #fff;
            font-size: 18px; /* icon size */
        }


        @media (max-width: 768px) {
            .mobile-stack {
                margin-bottom: 15px;
            }
        }
    </style>

</head>
<body>
  <!-- NAVBAR -->
  <?php include "includes/topnavbar.php" ?>

  <main>
    <div class="container my-4 px-2">

    <div class="row align-items-center mb-4">

        <!-- TITLE FIRST ON MOBILE -->
        <div class="col-12 col-md-6 order-1 order-md-1 mb-2 mb-md-0">
            <h2 class="fw-bold mb-0">Order Details</h2>
        </div>

        <!-- SEARCH BAR BELOW ON MOBILE -->
        <div class="col-12 col-md-6 order-2 order-md-2">
            <div class="d-flex align-items-center flex-nowrap">
                <label class="fw-semibold me-2">ORDER CODE:</label>
                <input type="text" class="form-control form-control-sm flex-grow-1" style="max-width:300px;" placeholder="Enter Order Code">
                <button class="btn ms-2"><i class="bi bi-search"></i></button>
            </div>
        </div>
    </div>


    <div class="row g-4">

        <!-- LEFT SIDE - ORDER ITEMS + STATUS -->
        <div class="col-lg-8">

            <!-- ORDER SUMMARY -->
            <div class="section-card mb-4">
                <h5 class="fw-bold">Order # 264813672</h5>
                <hr>

                <div class="order-item d-flex mb-3">
                    <img src="assets/images/mini_fan.jpg">
                    <div class="ms-3">
                        <p class="fw-semibold mb-1">BatStateU Mini Fan</p>
                        <p class="text-muted mb-0">Color: Pink</p>
                        <p class="fw-bold mt-1">₱150.00</p>
                    </div>
                    <span class="ms-auto fw-bold">2</span>
                </div>

                <div class="order-item d-flex mb-3">
                    <img src="assets/images/CollegeID.jpg">
                    <div class="ms-3">
                        <p class="fw-semibold mb-1">BatStateU ID Lace</p>
                        <p class="text-muted mb-0">Type: Version 1</p>
                        <p class="fw-bold mt-1">₱60.00</p>
                    </div>
                    <span class="ms-auto fw-bold">1</span>
                </div>

                <div class="order-item d-flex mb-3">
                    <img src="assets/images/pins.jpg">
                    <div class="ms-3">
                        <p class="fw-semibold mb-1">BatStateU Pins</p>
                        <p class="text-muted mb-0">Type: Version 1</p>
                        <p class="fw-bold mt-1">₱50.00</p>
                    </div>
                    <span class="ms-auto fw-bold">1</span>
                </div>

                <div class="order-item d-flex mb-3">
                    <img src="assets/images/vacuum_flask.jpg">
                    <div class="ms-3">
                        <p class="fw-semibold mb-1">BatStateU Vaccuum Flask</p>
                        <p class="text-muted mb-0">Color: Black Customized Name: Cassie</p>
                        <p class="fw-bold mt-1">₱250.00</p>
                    </div>
                    <span class="ms-auto fw-bold">1</span>
                </div>

                <hr>
                <div class="d-flex justify-content-end fw-bold fs-5">Total: ₱510.00</div>
            </div>

            <!-- ORDER STATUS --> 
            <div class="section-card mb-4">
                <h5 class="fw-bold">Order Status</h5>
                <hr>

                <!-- Order Placed -->
                <p class="d-flex align-items-start mb-3">
                    <span class="status-dot d-flex justify-content-center align-items-center me-2">
                        <i class="bi bi-basket-fill text-white"></i>
                    </span>
                    <span>
                        <strong class="fs-5">Order Placed</strong><br>
                        <span class="text-muted">Your order has been successfully placed.</span><br>
                        <small class="text-muted">October 1, 2025 9:45 AM</small>
                    </span>
                </p>

                <!-- Order Approved -->
                <p class="d-flex align-items-start mb-3">
                    <span class="status-dot d-flex justify-content-center align-items-center me-2">
                        <i class="bi bi-check2-circle text-white"></i>
                    </span>
                    <span>
                        <strong class="fs-5">Order Approved</strong><br>
                        <span class="text-muted">Seller has reviewed and approved your order.</span><br>
                        <small class="text-muted">October 1, 2025 11:30 AM</small>
                    </span>
                </p>

                <!-- Preparing for Pickup -->
                <p class="d-flex align-items-start mb-3">
                    <span class="status-dot d-flex justify-content-center align-items-center me-2">
                        <i class="bi bi-box-seam text-white"></i>
                    </span>
                    <span>
                        <strong class="fs-5">Preparing for Pickup</strong><br>
                        <span class="text-muted">Your item is currently being prepared.</span><br>
                        <small class="text-muted">October 7, 2025 8:00 AM</small>
                    </span>
                </p>

                <!-- Ready for Pickup -->
                <p class="d-flex align-items-start mb-3">
                    <span class="status-dot d-flex justify-content-center align-items-center me-2">
                        <i class="bi bi-truck text-white"></i>
                    </span>
                    <span>
                        <strong class="fs-5">Ready for Pickup</strong><br>
                        <span class="text-muted">Your order is ready to be claimed.</span><br>
                        <small class="text-muted">Pickup Time: October 7, 2025 2:30 PM</small>
                    </span>
                </p>

                <!-- Order Completed -->
                <p class="d-flex align-items-start mb-3">
                    <span class="status-dot d-flex justify-content-center align-items-center me-2">
                        <i class="bi bi-check2-all text-white"></i>
                    </span>
                    <span>
                        <strong class="fs-5">Order Completed</strong><br>
                        <span class="text-muted">You have successfully claimed your order.</span><br>
                        <small class="text-muted">October 7, 2025 2:35 PM</small>
                    </span>
                </p>
            </div>


        </div>

        <!-- RIGHT SIDE - STATUS + CUSTOMER + PAYMENT -->
        <div class="col-lg-4">

            <!-- ORDER STATUS BOX -->
            <div class="section-card mobile-stack mb-4">
                <h5 class="fw-bold mb-3">Order Status</h5>
                <div class="text-center">
                    <i class="bi bi-box-seam" style="font-size:70px;"></i>
                    <h5 class="fw-bold mt-3">Order Completed</h5>
                    <p class="mb-0">ID: 12345678</p>
                    <p class="text-muted">Payment Mode: Online Payment</p>
                </div>
            </div>

            <!-- CUSTOMER DETAILS -->
            <div class="section-card mb-4 p-3">
                <!-- Top row: Picture on left, Name/SR Code on right -->
                <div class="row align-items-center mb-2">
                    <div class="col-md-3 text-start">
                        <img src="assets/images/1x1.png" class="box rounded" width="70" height="70">
                    </div>
                    <div class="col-md-8">
                        <p class="fw-semibold mb-1 fs-5">Cassandra A. Del Rio</p>
                        <p class="text-muted mb-0"><b>SR Code:</b> 25-0000</p>
                    </div>
                </div>

                <!-- Bottom row: Email and Phone (full width) -->
                <div class="row mt-2">
                    <div class="col-12">
                        <p class="mb-1"><i class="bi bi-envelope-fill me-1"></i> 25-0000@batstate-u.edu.ph</p>
                        <p class="mb-0"><i class="bi bi-telephone-fill me-1"></i> +639 123 456 789</p>
                    </div>
                </div>
            </div>



            <!-- PAYMENT DETAILS -->
            <div class="section-card mobile-stack mb-4">
                <h5 class="fw-bold mb-3">Payment Details</h5>

                <p class="mb-1"><strong>Payment Method:</strong> Online Payment (Maya)</p>
                <p class="mb-1"><strong>Payment Status:</strong> Paid</p>
                <p class="mb-1"><strong>Amount to Pay:</strong> ₱510.00</p>
                <p class="mb-1"><strong>Transaction Ref No.:</strong> PMY-239481058</p>
                <p class="mb-1"><strong>Payment Date & Time:</strong> 10/01/2025 9:44</p>
                <p class="mb-1"><strong>Remarks:</strong> Payment successfully received.</p>
            </div>

        </div>
    </div>
</div>

    
      
  </main>

    <!-- Botton Navbar -->
    <?php include "includes/botnavbar.php" ?>

    <!-- FOOTER -->
    <footer class="footer text-white mt-auto d-flex justify-content-center align-items-center">
        <p class="mb-0">&copy; 2025 BSU Cart. All rights reserved.</p>
    </footer>

    <!-- Bootstrap CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>



    
</body>
</html>
