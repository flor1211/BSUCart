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

    <div class="mb-4">

    <!-- BACK -->
    <a href="orders.php" 
        class="d-inline-flex align-items-center"
        style="color:#6c757d; font-weight:500; font-size:0.95rem; text-decoration:none;">
            <i class="bi bi-chevron-left" style="font-size: 1.1rem; margin-top: 1px;"></i>
            <span class="ms-1" style="letter-spacing:0.5px;">BACK</span>
    </a>

    <!-- ORDER DETAILS -->
    <h2 class="fw-bold mb-0 mt-2">Order Details</h2>

</div>


    <div class="row g-4">

        <!-- LEFT SIDE - ORDER ITEMS + STATUS -->
        <div class="col-lg-8">

            <!-- ORDER PRODUCTS -->
            <div class="section-card mb-4 p-3 border rounded shadow-sm bg-white">

                <h5 class="fw-bold mb-3">Order No. 5602749</h5>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td><img src="assets/images/mini_fan.jpg" class="box rounded" height="70"></td>
                                <td>
                                    <p class="fw-semibold mb-0">BatStateU Mini Fan</p>
                                    <small class="text-muted">Color: Pink</small>
                                </td>
                                <td>₱150.00</td>
                                <td>2</td>
                                <td>₱300.00</td>
                            </tr>

                            <tr>
                                <td><img src="assets/images/CollegeID.jpg" class="box rounded" height="70"></td>
                                <td>
                                    <p class="fw-semibold mb-0">BatStateU ID Lace</p>
                                    <small class="text-muted">Type: Version 1</small>
                                </td>
                                <td>₱60.00</td>
                                <td>1</td>
                                <td>₱60.00</td>
                            </tr>

                            <tr>
                                <td><img src="assets/images/pins.jpg" class="box rounded" height="70"></td>
                                <td>
                                    <p class="fw-semibold mb-0">BatStateU Pins</p>
                                    <small class="text-muted">Type: Version 1</small>
                                </td>
                                <td>₱50.00</td>
                                <td>1</td>
                                <td>₱50.00</td>
                            </tr>

                            <tr>
                                <td><img src="assets/images/vacuum_flask.jpg" class="box rounded" height="70"></td>
                                <td>
                                    <p class="fw-semibold mb-0">BatStateU Vacuum Flask</p>
                                    <small class="text-muted">Color: Black | Customized Name: Cassie</small>
                                </td>
                                <td>₱250.00</td>
                                <td>1</td>
                                <td>₱250.00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="text-end fw-bold fs-5 mt-3">
                    Total: <span class="text-dark">₱660.00</span>
                </div>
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
