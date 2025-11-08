<?php
  session_start();

  if (!isset($_SESSION['user_id'])) {
      header("Location: ../signIn.php");
      exit();
  }

  require_once __DIR__ . '/../../controllers/UserController.php';
  require_once __DIR__ . '/../../controllers/ProductController.php';
  require_once __DIR__ . '/../../controllers/CartController.php';
  require_once __DIR__ . '/../../config/helpers.php';

  $userController = new UserController();

  $userID = $_SESSION['user_id'];

  $profile = $userController->fetchUserProfile($userID);

  $cartController = new CartController();
  $items = [];

  if (isset($_GET['buy_now']) || isset($_SESSION['buy_now'])) {

    $productController = new ProductController();
    $variation = $productController->fetchProductVariationInfobyId($_SESSION['buy_now']['variation_id']);

    // Check stock 
    if ($variation['data']['variation_stock'] < $_SESSION['buy_now']['quantity']){
        unset($_SESSION['buy_now']);

        $_SESSION['message'] = "Not enough stock for " . $variation['data']['product_name'] . ".";
        header("Location: failedCheckout.php");
        exit();
    }

    $singleItem = $variation['data'];
    $singleItem['quantity'] = $_SESSION['buy_now']['quantity'];
    $items['data'] = [$singleItem];

  } else {
    $items = $cartController->fetchCartItems($userID);

    // Check stock
    if (!empty($items['data']) && is_array($items['data'])) {
        foreach ($items['data'] as $item) {
            if ($item['quantity'] > $item['variation_stock']) {
                $_SESSION['message'] = "Not enough stock for {$item['product_name']}.";
                header("Location: failedCheckout.php");
                exit();
            }
        }
    }
  }


?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BSU Cart | Checkout</title>

  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

  <link rel="stylesheet" href="../assets/css/pages.css">

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

  <!-- Flatpickr CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

  <!-- Flatpickr JS -->
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>


  <style>
    /* General cards */
    main .card {
      border-radius: 10px;
      border: 1px solid #eee;
    }

    main .card-title {
      font-size: 1.1rem;
      margin-bottom: 0.8rem;
      font-family: "Poppins", sans-serif;
    }

    /* Inputs & labels */
    main input, 
    main .form-check-label {
      font-size: 0.9rem;
      font-family: "Roboto", sans-serif;
    }

    .custom-body {
      padding: 25px;  /* adjust padding here */
    }

    /* Order summary images */
    #order_summary img {
      border-radius: 6px;
      width: 70px;
      height: 70px;
      object-fit: cover;
    }

    /* Confirm button */
    #confirm_order button {
      font-size: 1rem;
      padding: 12px;
      border-radius: 8px;
      transition: 0.3s;
    }

    #confirm_order button:hover {
      background-color: #b22222;
    }

    /* Calendar & time style */
    .custom-date {
      font-family: "Roboto", sans-serif;
      font-size: 0.9rem;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      transition: border-color 0.3s, box-shadow 0.3s;
    }

    .custom-date:focus {
      border-color: #dc3545;
      box-shadow: 0 0 5px rgba(220, 53, 69, 0.4);
      outline: none;
    }

    /* Remove green check icons for valid inputs */
    .was-validated .form-control:valid,
    .form-control.is-valid {
      border-color: #ced4da !important;
      background-image: none !important;
      padding-right: 0.75rem !important;
    }

    /* Order summary images custom */
    .order-img {
      border-radius: 6px;
      width: 70px;
      height: 70px;
      object-fit: cover;
      border: none;
      padding: 0;
    }

    /* Payment icons spacing */
    #payment_method .form-check-label i {
      margin-right: 6px;
      font-size: 1rem;
      color: #090909ff;
    }

  </style>
</head>

<body>
  <!-- NAVBAR -->
  <?php include "../includes/topnavbar.php" ?>

  <main class="container my-5">
    <div class="row g-4">

      <!-- LEFT SIDE -->
      <div class="col-lg-8">
        <form method="POST" action="../../api/checkout/checkout.php" id="checkoutForm" class="needs-validation" novalidate>
        <!-- PERSONAL INFO -->
        <div id="personal_info" class="card shadow-sm mb-4 border-2">
          <div class="card-body custom-body">
            <h5 class="card-title fw-bold mb-3">Personal Information</h5>
            <div class="row g-3">

              <!-- First Name -->
              <div class="col-md-6">
                <label for="firstName" class="form-label">First Name</label>
                <input type="text" id="firstName" name="firstname" class="form-control" 
                      placeholder="Enter your first name" 
                      pattern="^[A-Za-z. ]+$"
                      value="<?= htmlspecialchars($profile['data']['profile_firstname']) ?>" 
                      required>
                <div class="invalid-feedback">First name must contain letters and periods only.</div>
              </div>

              <!-- Last Name -->
              <div class="col-md-6">
                <label for="lastName" class="form-label">Last Name</label>
                <input type="text" id="lastName" class="form-control" name="lastname" 
                      placeholder="Enter your last name" 
                      pattern="^[A-Za-z. ]+$"
                      value="<?= htmlspecialchars($profile['data']['profile_lastname']) ?>" 
                      required>
                <div class="invalid-feedback">Last name must contain letters and periods only.</div>
              </div>

              <!-- Sr-Code -->
              <div class="col-md-6">
                <label for="srcode" class="form-label">Student Code (SR-Code)</label>
                <input type="text" id="srcode" class="form-control" name="srcode" 
                      placeholder="Format: 00-00000" 
                      pattern="^[0-9]{2}-[0-9]{5}$"
                      value="<?= htmlspecialchars($profile['data']['profile_srcode']) ?>" 
                      required>
                <div class="invalid-feedback">Format must be: 00-00000</div>
              </div>

              <!-- Contact Number -->
              <div class="col-md-6">
                <label for="contactNumber" class="form-label">Contact Number</label>
                <div class="input-group">
                  <span class="input-group-text">+63</span>
                  <input type="tel" id="contactNumber" class="form-control" name="mobile" 
                        placeholder="9XXXXXXXXX"
                        pattern="^9[0-9]{9}$"
                        maxlength="10"
                        value="<?= htmlspecialchars(preg_replace('/^63/', '', $profile['data']['profile_number'])) ?>"
                        required>
                  <div class="invalid-feedback">Enter a valid 10-digit mobile number.</div>
                </div>
              </div>

              <!-- Email Address -->
              <div class="col-12">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" class="form-control" name="email" 
                      placeholder="example@gmail.com"
                      pattern="^[a-zA-Z0-9._%+\-]+@(gmail\.com|g\.batstate-u\.edu\.ph)$"
                      value="<?= htmlspecialchars($profile['data']['user_email']) ?>"
                      required>
                <div class="invalid-feedback">Must be @gmail.com or @g.batstate-u.edu.ph</div>
              </div>

            </div>
          </div>
        </div>

        <!-- PICKUP SCHEDULE -->
        <div id="pickup_schedule" class="card shadow-sm mb-4 border-2">
          <div class="card-body custom-body">
            <h5 class="card-title fw-bold mb-3">Additional Note / Instruction <i>(optional)</i></h5>
            <div class="row g-3">

              <!-- Date Picker -->
              <!-- <div class="col-md-6">
                <label for="pickupDate" class="form-label">Select Date</label>
                <div class="input-group">
                  <span class="input-group-text bg-light"><i class="bi bi-calendar-event"></i></span>
                  <input type="text" id="pickupDate" class="form-control flatpickr-date" name="date" 
                        placeholder="Choose a date" required>
                  <div class="invalid-feedback">Please select a pick-up date.</div>
                </div>
              </div> -->

              <!-- Time Picker -->
              <!-- <div class="col-md-6">
                <label for="pickupTime" class="form-label">Select Time</label>
                <div class="input-group">
                  <span class="input-group-text bg-light"><i class="bi bi-clock"></i></span>
                  <select id="pickupTime" class="form-select" name="time" required>
                    <option value="">Choose a time</option>
                    Morning Options
                    <option value="08:00:00">8:00 AM</option>
                    <option value="08:30:00">8:30 AM</option>
                    <option value="09:00:00">9:00 AM</option>
                    <option value="09:30:00">9:30 AM</option>
                    <option value="10:00:00">10:00 AM</option>
                    <option value="10:30:00">10:30 AM</option>
                    <option value="11:00:00">11:00 AM</option>
                    <option value="11:30:00">11:30 AM</option>

                    Afternoon Options
                    <option value="12:00:00">12:00 PM</option>
                    <option value="12:30:00">12:30 PM</option>
                    <option value="13:00:00">1:00 PM</option>
                    <option value="13:30:00">1:30 PM</option>
                    <option value="14:00:00">2:00 PM</option>
                    <option value="14:30:00">2:30 PM</option>
                    <option value="15:00:00">3:00 PM</option>
                    <option value="15:30:00">3:30 PM</option>
                    <option value="16:00:00">4:00 PM</option>

                  </select>
                  <div class="invalid-feedback">Please select a pick-up time.</div>
                </div>
              </div> -->

              <!-- Notes -->
              <div class="col-12">
                <!-- <label for="pickupNote" class="form-label"></label> -->
                <textarea id="pickupNote" class="form-control" rows="2" name="note" 
                          placeholder="Any special instructions or messages..."></textarea>
              </div>

            </div>
          </div>
        </div>

        <!-- PAYMENT METHOD -->
        <div id="payment_method" class="card shadow-sm mb-4 border-2">
          <div class="card-body custom-body">
            <h5 class="card-title fw-bold mb-3">Payment Method</h5>
              <div class="d-flex flex-row gap-4 flex-wrap">

                <!-- Online Payment -->
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="payment" value="online" id="onlinePayment" required>
                  <label class="form-check-label d-inline-flex align-items-center gap-2 text-nowrap" for="onlinePayment">
                    <i class="bi bi-credit-card-2-front"></i> Online Payment
                  </label>
                </div>

                <!-- Onsite Payment -->
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="payment" value="onsite" id="onsitePayment" required>
                  <label class="form-check-label d-inline-flex align-items-center gap-2 text-nowrap" for="onsitePayment">
                    <i class="bi bi-cash-coin"></i> Onsite Payment
                  </label>
                </div>

              </div>
          </div>
        </div>
        </form>
      </div>

      <!-- RIGHT SIDE -->
      <div class="col-lg-4">

        <!-- ORDER SUMMARY -->
        <div id="order_summary" class="card shadow-sm mb-4 border-2">
          <div class="card-body custom-body">
            <h5 class="card-title fw-bold mb-3">Order Summary</h5>

            <?php $grandTotal = 0; ?>

            <?php foreach ($items['data'] as $item): 
              $subtotal = $item['variation_price'] * $item['quantity'];
              $grandTotal += $subtotal;
            ?>
              <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                <div class="d-flex align-items-center">
                  <img src="<?= image($item['product_image']) ?>" class="order-img me-3" alt="<?= htmlspecialchars($item['product_name']) ?>">
                  <div>
                    <p class="p-0 m-0 fw-semibold small"><?= htmlspecialchars($item['product_name']) ?></p>
                    <span class="text-muted small"><?= htmlspecialchars($item['variation_name']) ?></span><br>
                    <span class="text-muted small">₱<?= number_format($item['variation_price'], 2) ?> x <?= htmlspecialchars($item['quantity']) ?></span>
                  </div>
                </div>
                <div class="text-end">
                  <span class="fw-semibold">₱<?= number_format($subtotal, 2) ?></span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>


        <!-- TOTAL AND CONFIRM ORDER -->
        <div id="confirm_order" class="card shadow-sm border-2">
          <div class="card-body custom-body">
            <div class="d-flex justify-content-between fw-semibold mt-2">
              <span>Sub Total:</span>
              <span>₱ <?= number_format($grandTotal, 2) ?></span>
            </div>
            <div class="d-flex justify-content-between border-bottom pb-2">
              <span class="small text-muted">Excl. Handling Charge</span>
            </div>
            <div class="d-flex justify-content-between fw-bold mt-2">
              <span>Total:</span>
              <span>₱ <?= number_format($grandTotal, 2) ?></span>
            </div>
            <button id="confirmBtn" class="btn btn-danger w-100 mt-4 fw-bold" type="button">
              <span id="btnText">CONFIRM ORDER</span>
              <div id="btnSpinner" class="spinner-border spinner-border-sm text-light ms-2 d-none" role="status">
                <span class="visually-hidden">Loading...</span>
              </div>
            </button>

          </div>
        </div>


      </div>

    </div>
  </main>

  <!-- Botton Navbar -->
  <!-- </?php include "includes/botnavbar.php" ?> -->
  
  <!-- FOOTER -->
  <footer class="footer text-white mt-auto d-flex justify-content-center align-items-center">
    <p class="mb-0">&copy; 2025 BSU Cart. All rights reserved.</p>
  </footer>



  <script>
    flatpickr("#pickupDate", {
      dateFormat: "F j, Y",
      minDate: "today",
    });

  </script>
  
  <!-- Checkout -->
  <script>
    document.getElementById("confirmBtn").addEventListener("click", function () {
      const form = document.getElementById("checkoutForm");
      const forms = document.querySelectorAll(".needs-validation");

      let allValid = true;
      forms.forEach(f => {
        if (!f.checkValidity()) {
          f.classList.add("was-validated");
          allValid = false;
        }
      });

      if (!allValid) return;

      // Show spinner & disable button
      const btn = this;
      const spinner = document.getElementById("btnSpinner");
      const btnText = document.getElementById("btnText");

      btn.disabled = true;
      spinner.classList.remove("d-none");
      btnText.textContent = "Processing...";

      // Submit the form
      form.submit();
    });
  </script>

</body>
</html>
