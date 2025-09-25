<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BSU Cart | Checkout</title>

  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

  <link rel="stylesheet" href="assets/css/pages.css">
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
  <?php include "includes/topnavbar.php" ?>

  <main class="container my-5">
  <div class="row g-4">
    <!-- LEFT SIDE -->
    <div class="col-lg-8">

      <!-- PERSONAL INFO -->
      <div id="personal_info" class="card shadow-sm mb-4">
        <div class="card-body">
          <h5 class="card-title fw-bold">Personal Information</h5>
          <form class="row g-3 needs-validation" novalidate>
            <div class="col-md-6">
              <input type="text" class="form-control" placeholder="First Name" 
                pattern="^[A-Za-z. ]+$" required>
              <div class="invalid-feedback">First name must contain letters and periods only.</div>
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" placeholder="Last Name" 
                pattern="^[A-Za-z. ]+$" required>
              <div class="invalid-feedback">Last name must contain letters and periods only.</div>
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control" placeholder="Sr-Code" 
                pattern="^[0-9]{2}-[0-9]{5}$" required>
              <div class="invalid-feedback">Format must be: 00-00000</div>
            </div>
            <div class="col-md-6">
              <input type="tel" class="form-control" placeholder="Mobile Number" 
                pattern="^09[0-9]{9}$" required>
              <div class="invalid-feedback">Enter a valid 11-digit PH mobile number (e.g. 09XXXXXXXXX).</div>
            </div>
            <div class="col-12">
              <input type="email" class="form-control" placeholder="Email Account" 
                pattern="^[a-zA-Z0-9._%+-]+@(gmail\.com|g\.batstate-u\.edu\.ph)$" required>
              <div class="invalid-feedback">Must be @gmail.com or @g.batstate-u.edu.ph</div>
            </div>
          </form>
        </div>
      </div>

      <!-- PICKUP SCHEDULE -->
      <div id="pickup_schedule" class="card shadow-sm mb-4">
        <div class="card-body">
          <h5 class="card-title fw-bold">Pick up Schedule</h5>
          <form class="row g-3 needs-validation" novalidate>
            <div class="col-md-6">
              <input type="date" class="form-control custom-date" required>
              <div class="invalid-feedback">Please select a date.</div>
            </div>
            <div class="col-md-6">
              <input type="time" class="form-control custom-date" required>
              <div class="invalid-feedback">Please select a time.</div>
            </div>
            <div class="col-12">
              <input type="text" class="form-control" placeholder="Note">
            </div>
          </form>
        </div>
      </div>

      <!-- PAYMENT METHOD -->
      <div id="payment_method" class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title fw-bold">Payment Method</h5>
          <form class="needs-validation" novalidate>
            <div class="form-check form-check-inline mt-2">
              <input class="form-check-input" type="radio" name="payment" id="online" required>
              <label class="form-check-label" for="online">
                <i class="bi bi-paypal"></i> Online Payment
              </label>
              <div class="invalid-feedback">Please choose a payment method.</div>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="payment" id="onsite" required>
              <label class="form-check-label" for="onsite">
                <i class="bi bi-cash-coin"></i> Onsite Payment
              </label>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="col-lg-4">
      <!-- ORDER SUMMARY -->
      <div id="order_summary" class="card shadow-sm mb-4">
        <div class="card-body">
          <h5 class="card-title fw-bold">Order Summary</h5>

          <!-- Sample Items -->
          <div class="d-flex align-items-center mb-3 border-bottom pb-2">
            <img src="assets/images/unif_blouse.jpg" class="order-img me-3">
            <div class="flex-grow-1">
              <p class="mb-1 small fw-semibold">Women’s Classic Fit College Uniform Blouse</p>
              <span class="text-muted small">₱380.00</span>
            </div>
            <span class="badge bg-light text-dark">1</span>
          </div>

          <div class="d-flex align-items-center mb-3 border-bottom pb-2">
            <img src="assets/images/unif_skirt.jpg" class="order-img me-3">
            <div class="flex-grow-1">
              <p class="mb-1 small fw-semibold">Women’s Classic Fit College Uniform Skirt</p>
              <span class="text-muted small">₱230.00</span>
            </div>
            <span class="badge bg-light text-dark">1</span>
          </div>

          <div class="d-flex align-items-center mb-3 border-bottom pb-2">
            <img src="assets/images/bsu_notebook.jpg" class="order-img me-3">
            <div class="flex-grow-1">
              <p class="mb-1 small fw-semibold">BSU Premium College Notebook – Classic Red</p>
              <span class="text-muted small">₱300.00</span>
            </div>
            <span class="badge bg-light text-dark">1</span>
          </div>

          <div class="d-flex align-items-center mb-3 border-bottom pb-2">
            <img src="assets/images/ballpen.jpg" class="order-img me-3">
            <div class="flex-grow-1">
              <p class="mb-1 small fw-semibold">BSU Premium College Ballpen with Case</p>
              <span class="text-muted small">₱110.00</span>
            </div>
            <span class="badge bg-light text-dark">1</span>
          </div>
        </div>
      </div>

      <!-- CONFIRM ORDER -->
      <div id="confirm_order" class="card shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between fw-semibold mt-2">
            <span>Sub Total:</span>
            <span>₱1020.00</span>
          </div>
          <div class="d-flex justify-content-between border-bottom pb-2">
            <span class="small text-muted">Excl. Handling Charge</span>
          </div>
          <div class="d-flex justify-content-between fw-bold mt-2">
            <span>Total:</span>
            <span>₱1020.00</span>
          </div>
          <button id="confirmBtn" class="btn btn-danger w-100 mt-4 fw-bold" type="button">
            CONFIRM ORDER
          </button>

          <!-- Thank You Message -->
          <div id="thankYouMsg" class="alert alert-success text-center mt-3 d-none">
            ✅ Thank you for your purchase!
          </div>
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

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

  <script>
  // Bootstrap validation + custom thank you logic
  document.getElementById("confirmBtn").addEventListener("click", function () {
    const forms = document.querySelectorAll(".needs-validation");
    let allValid = true;

    forms.forEach(form => {
      if (!form.checkValidity()) {
        form.classList.add("was-validated");
        allValid = false;
      }
    });

    if (allValid) {
      document.getElementById("thankYouMsg").classList.remove("d-none");
      document.getElementById("thankYouMsg").scrollIntoView({ behavior: "smooth" });
    }
  });
  </script>
</body>
</html>
