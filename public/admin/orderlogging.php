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
        
        /* ====== PAGE STYLING ====== */

        .container {
            padding: 20px 20px 20px 20px;
        }
        .order-box {
        border: 1px solid #ccc;
        border-radius: 6px;
        padding: 30px;
        background-color: #fff;
        }

        .order-items img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 5px;
        }

        .btn-red {
        background-color: #a80000;
        color: #fff;
        font-weight: 500;
        border-radius: 20px;
        padding: 5px 18px;
        }

        .btn-red:hover {
        background-color: #7a0000;
        color: #fff;
        }

        .order-logging-title {
        font-weight: 700;
        font-size: 1.8rem;
        }

        .order-subtitle {
        font-size: 1rem;
        color: #555;
        }

        .order-box {
        border: 1px solid #ccc;
        border-radius: 6px;
        padding: 30px;
        margin-bottom: 20px;
        background-color: #fff;
        }

        .order-items img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 5px;
        }

        .label-title {
        font-weight: 600;
        }

        .btn-red {
        background-color: #a80000;
        color: #fff;
        font-weight: 500;
        border-radius: 20px;
        padding: 5px 18px;
        }

        .btn-red:hover {
        background-color: #7a0000;
        color: #fff;
        }

        .amount-due {
        background-color: #f5f5f5;
        border-radius: 4px;
        padding: 5px 10px;
        }

        /* Each order item has its own box with separator */
        .order-item-box {
        border: 1px solid #ddd;
        border-radius: 6px;
        padding: 12px;
        background-color: #fff;
        position: relative;
        }

        /* Gray number circle positioned on far left */
        .item-qty {
        margin-left: auto;
        }

        .item-qty span {
        display: inline-block;
        width: 28px;
        height: 28px;
        background-color: #e0e0e0; /* light gray */
        color: #333;
        font-weight: bold;
        border-radius: 50%;
        text-align: center;
        line-height: 28px;
        font-size: 14px;
        }

        .order-item-box img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 5px;
        }
        .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 15px;
        font-size: 0.95rem;
        border-bottom: 1px solid #ccc;
        background: #fff;
        }

        .order-item {
        display: flex;
        gap: 12px;
        align-items: center;
        padding: 15px;
        border-bottom: 1px solid #ddd;
        }

        .order-item:last-child {
        border-bottom: none;
        }

        .order-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        padding: 12px 15px;
        border-top: 1px solid #ccc;
        background: #fff;
        }

        .order-footer .total {
        font-weight: 600;
        color: #000;
        font-size: 0.95rem;
        }

        .item-qty {
        margin-right: 10px;   /* space between number and image */
        flex-shrink: 0;  
        }

        .item-qty span {
        display: inline-block;
        width: 28px;
        height: 28px;
        background-color: #f1f1f1ff;
        color: #333;
        font-weight: bold;
        border-radius: 4px;
        text-align: center;
        line-height: 28px;
        font-size: 14px;
        }

        @media (max-width: 768px) {

        .main-container {
            margin: 10px;
        }

        .order-sodium {
            padding: 15px;
        }
        /* Para yung dalawang box (Payment at Status) mag-stack */
        .order-box.row > div {
            width: 100% !important;
        }

        /* Para buttons mag full width sa mobile */
        .order-box .btn-red {
            width: 100%;
            margin-top: 8px;
        }

        /* Adjust font sizes for smaller screens */
        .order-logging-title {
            font-size: 1.5rem;
        }

        .order-subtitle {
            font-size: 0.95rem;
        }

        /* Shrink product image sa order item */
        .order-item img {
            width: 55px;
            height: 55px;
        }

        /* Mas maliit yung quantity box */
        .item-qty span {
            width: 24px;
            height: 24px;
            line-height: 24px;
            font-size: 12px;
        }


        /* Title section stack */
        .d-flex.justify-content-between.align-items-center {
            flex-direction: column;
            align-items: flex-start !important;
        }

        .d-flex.justify-content-between.align-items-center > div {
            width: 100%;
            margin-bottom: 10px;
        }
        }

        .equal-box {
        max-width: 1300px; 
        margin: 0 auto;   
        }

        /* Control size ng product images sa Order Details */
        .order-item img {
        width: 80px;   /* adjust mo (70–90px usually sakto) */
        height: 80px;  /* fixed height para pantay lahat */
        object-fit: cover; /* para hindi ma-stretch, crop lang */
        border-radius: 6px;
        }

        /* Payment + Order Status Container */
        .payment-box {
        border: 1px solid #ccc;
        border-radius: 6px;
        padding: 30px;
        margin-bottom: 20px;
        background-color: #fff;
        }

        /* Para gumanda spacing ng labels sa Payment/Status */
        .payment-box .label-title {
        font-weight: 600;
        margin-bottom: 4px;
        display: inline-block;
        }

        /* Para maganda ang look ng input at select */
        .payment-box input,
        .payment-box select {
        font-size: 0.95rem;
        border-radius: 6px;
        }

        /* Buttons style same as red button */
        .payment-box .btn-red {
        width: 100%;
        border-radius: 20px;
        padding: 8px 18px;
        margin-top: 8px;
        }

        /* Mobile responsive stacking */
        @media (max-width: 768px) {
        .payment-box.row > div {
            width: 100% !important;
        }
        .payment-box .btn-red {
            width: 100%;
        }
        .container {
            padding: 15px !important;
        }
        }
    </style>

</head>

<body>

    <div class="layout">

        <!-- Sidebar -->
        <?php include "includes/newsidebar.php" ?>

        <main class="main-content">
            <div class="page-header d-flex align-items-center">
                <button class="sidebar-menu-button me-2">
                    <span class="material-symbols-rounded">menu</span>
                </button>
                <h1 class="mb-0">Users</h1>

                <div class="ms-auto d-flex align-items-center gap-2">
                    <button class="btn btn-outline-dark btn-sm">
                        <i class="bi bi-download"></i><span><strong> Import</strong></span> 
                    </button>
                    <button class="btn btn-outline-dark btn-sm">
                        <i class="bi bi-upload"></i><span><strong> Export</strong></span> 
                    </button>
                    <div class="vr mx-2"></div>
                    <button class="btn btn-danger btn-sm " data-bs-toggle="modal" data-bs-target="#addProductModal">
                        <i class="bi bi-plus-lg"></i><span> Add Users</span>
                    </button>
                </div>
            </div>

            <div class="content">
                <main class="container">

                    <!-- Title Row -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 class="order-logging-title">Order Logging</h2>
                        <p class="order-subtitle">Online Payment</p>
                    </div>
                    <div>
                        <label for="orderCode" class="me-2 fw-semibold">ORDER CODE:</label>
                        <input type="text" id="orderCode" class="form-control d-inline-block" style="width:220px;">
                        <button class="btn btn-light ms-1"><i class="bi bi-search"></i></button>
                    </div>
                    </div>

                    <!-- Order Detail Container -->
                    <div class="order-box mb-3 equal-box">
                    <!-- Header -->
                    <div class="order-header d-flex justify-content-between align-items-center">
                        <div><strong>Order #264813672</strong></div>
                        <div class="status-pill status-ready">Online Payment</div>
                    </div>

                    <!-- ITEM 1 -->
                    <div class="order-item d-flex align-items-center">
                        <img src="../assets/images/CollegeBlouse.jpg" alt="item" class="me-3">
                        <div>
                        <p class="mb-0 fw-semibold">Women’s Classic Fit College Uniform Blouse in Premium Cotton Fabric</p>
                        <small>Color: Classic White &nbsp;&nbsp; Size: Medium</small>
                        <p class="mb-0">₱380.00</p>
                        </div>
                        <div class="item-qty"><span>1</span></div>
                    </div>

                    <!-- ITEM 2 -->
                    <div class="order-item d-flex align-items-center">
                        <img src="../assets/images/id_lace.jpg" alt="item" class="me-3">
                        <div>
                        <p class="mb-0 fw-semibold">BatStateU ID Lace</p>
                        <small>Type: Version 1</small>
                        <p class="mb-0">₱60.00</p>
                        </div>
                        <div class="item-qty"><span>1</span></div>
                    </div>

                    <!-- Footer -->
                    <div class="order-footer">
                        <span class="total">Total: ₱440.00</span>
                    </div>
                    </div>


                        <!-- Payment + Status Container -->
                        <div class="payment-box row equal-box">
                    <!-- Payment -->
                    <div class="col-md-6 mb-3">
                        <p class="fw-semibold">Payment Method: ONLINE</p>
                        <p><span class="label-title">Amount Due:</span> <span class="amount-due">₱440.00</span></p>
                        <div class="mb-2">
                        <label class="label-title">Transaction Reference No.:</label>
                        <input type="text" class="form-control mt-1">
                        </div>
                        <button class="btn btn-red w-100">Confirm Payment</button>
                    </div>

                    <!-- Order Status -->
                    <div class="col-md-6 mb-3">
                        <p class="fw-semibold">Order Status</p>
                        <p><span class="label-title">Current Status:</span> 
                        <input type="text" value="Pending" class="form-control d-inline-block mt-1">
                        </p>
                        <div class="mb-2">
                        <label class="label-title">Update to:</label>
                        <select class="form-select mt-1">
                            <option value="Pending">Pending</option>
                            <option value="Paid">Paid</option>
                            <option value="Processing">Processing</option>
                            <option value="Completed">Completed</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                        </div>
                        <div class="mb-2">
                        <label class="label-title">Remarks:</label>
                        <input type="text" class="form-control mt-1">
                        </div>
                        <button class="btn btn-red w-100">Update Status</button>
                    </div>
                    </div>
                </main>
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
