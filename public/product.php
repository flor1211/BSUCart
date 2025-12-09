<?php

  session_start();

  include "includes/session.php";


  require_once __DIR__ . '/../controllers/ProductController.php';
  require_once __DIR__ . '/../config/helpers.php';

  $controller = new ProductController();
  $product = $controller->fetchProductbyId($_GET['id']);

  if (!$product['success']){
    header("Location: products.php");
    return;
  }

  if (!isset($_SESSION['loggedIn'])){
    $_SESSION['loggedIn'] = false;
  }

  if (isset($_SESSION['buy_now'])){
    unset($_SESSION['buy_now']);
  }

  // var_dump($rows);
  // exit();

  $name = $product['data']['product_name']; 
  $description = $product['data']['product_description']; 
  $category = $product['data']['category_id']; 

  $imagesData = $controller->fetchProductImagebyId($_GET['id']);
  $images = [];

  if ($imagesData['success'] && isset($imagesData['data']['data'])) {
      foreach ($imagesData['data']['data'] as $img) {
          $images[] = $img['image'];
      }
  } 

  $variationData = $controller->fetchProductVariationsbyId($_GET['id']);

  // if (!$variationData['success']) {
  //     echo "No variations";
  //     return;
  // }

  $variations = $variationData['data'] ?? [];

  // echo "<pre>";
  // print_r ($variations);
  // echo "</pre>";

  
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BSU Cart | Product</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

     <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="assets/css/signstyles.css">
    <link rel="stylesheet" href="assets/css/pages.css">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Notyf -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">

    <style> 
      main {
        padding: 30px 0;
      }

      .container { 
        max-width: 1200px !important;
      }

      .section-box {
        background: #ffffff !important;
        width: 100%;
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 10px;
        position: relative;
        z-index: 2;
      }
      
      .product-image {
        width: 100%;
        height: auto;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f8f8f8;
        border-radius: 10px;
        overflow: hidden;
      }

      .product-image img {
        width: 100%;
        height: 100%;
        object-fit: contain; 
        border-radius: 10px;
      }

      .product-info h3 {
        font-weight: bold;
        margin-bottom: 10px; 
      }

      #productPrice {
        font-size: 1.8rem;
        font-weight: bold;
        color: #b10000;
        margin: 15px 0;
      }

      .var-btn, .btn-buy, .btn-cart {
        cursor: pointer; 
      }

      .var-btn {
        min-width: 50px;
        padding: 8px 14px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s ease;
      }
      .var-btn.active {
        background: #b10000;
        color: #fff;
        border-color: #b10000; 
      }

      .btn-buy {
        background: #b10000;
        color: #fff;
        border-radius: 30px;
        font-weight: bold;
        width: 100%;
        padding: 10px;
        margin-bottom: 10px;
      }
      
      .btn-buy:hover {
        background: #8a0000;
        color: white;
      }

      .btn-cart {
        border: 2px solid #b10000;
        color: #b10000;
        border-radius: 30px;
        font-weight: bold;
        width: 100%;
        padding: 10px;
        background: #fff;
      }
      
      .btn-cart:hover {
        background: #8a0000;
        color: white;
      }

      .desc-box h5 {
        background: #eee;
        display: inline-block;
        padding: 5px 15px;
        border-radius: 6px;
        margin-bottom: 5px; 
        font-weight: bold;
      }

      .product-info p,
      .desc-box p {
        font-size: clamp(0.9rem, 1.5vw, 1.1rem);
        line-height: 1.6;
      }

      .desc-box ul {
        font-size: clamp(0.9rem, 1.5vw, 1.1rem);
        columns: 2;
      }

      .card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        transition: all 0.3s ease;
      }
      .card img {
        max-height: 180px;
        object-fit: contain;
      }
      .card:hover {
        transform: translateY(-5px);
      }
      .card-body small {
        font-weight: bold;
        color: #333;
      }

      /* Thumbnail styles */
      .thumb-img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border: 2px solid #ddd;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
      }
      .thumb-img:hover {
        border-color: #b10000;
      }
      .thumb-img.active {
        border-color: #b10000;
        box-shadow: 0 0 5px rgba(177,0,0,0.6);
      }

      @media (max-width: 768px) {
        .desc-box ul {
          columns: 1 !important;
        }
      }

      .scroll-row {
        display: flex;
        gap: 15px;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        -webkit-overflow-scrolling: touch;
        padding-bottom: 10px;
      }

      .scroll-row > div {
        flex: 0 0 auto;
        scroll-snap-align: start;
        width: 200px; 
      }

      /* Quantity selector */
      .quantity-selector label {
       margin: 0;
       margin-right: 10px; /* add spacing after Quantity */
       font-weight: 600;
      }
      .quantity-selector {
        display: flex;
        align-items: center;
        gap: 5px;
        margin: 15px 0;
      }

      .quantity-selector input {
        width: 60px;
        text-align: center;
        padding: 5px;
        border: 1px solid #ccc;
        border-radius: 6px;
      }

      .qty-btn {
       background: #fff;
       border: 1px solid #ccc;
       border-radius: 6px;
       padding: 5px 12px;
       cursor: pointer;
       font-weight: bold;
       transition: all 0.3s ease;
      }

      .qty-btn:hover,
      .qty-btn:active {
       background: #b10000;
       color: #fff;
      }

      input[type=number]::-webkit-inner-spin-button,
      input[type=number]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
      }

      .product-card {
       background: #fff;
       border-radius: 12px;
       padding: 15px;
       height: 100%;
       display: flex;
       flex-direction: column;
       justify-content: flex-start;
       box-shadow: 0 2px 6px rgba(0,0,0,0.1);
       transition: all 0.3s ease;
       border: 1px solid transparent;
      }

      .product-card:hover {
        transform: translateY(-5px) scale(1.02); 
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        border-color: #eee; 
      }

      .product-card img {
        max-height: 180px;
        object-fit: contain;
        margin-bottom: 10px;
        transition: transform 0.3s ease;
      }

      .product-info {
        text-align: left;
      }

      .product-title {
        font-size: 1rem;
        font-weight: 600;
        margin: 5px 0;
      }

      .price-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 5px;
      }

      .product-price {
        font-size: 1rem;
        font-weight: bold;
        color: #b10000;
        margin: 0;
      }

      .buy-btn {
        background: #b10000;
        color: #fff;
        font-weight: 600;
        font-size: 0.95rem;
        border: none;
        border-radius: 6px;   
        padding: 8px 0;
        width: 100%;
        transition: background 0.3s ease, transform 0.2s ease;
      }

      .buy-btn:hover {
        background: #8a0000;
        color: #fff;
        transform: scale(1.02);
      }
      .cart-btn {
        border: 2px solid #b10000;
        color: #b10000;
        background: transparent;
        padding: 5px 10px;
        border-radius: 6px;
        transition: all 0.3s ease;
      }

      .cart-btn:hover {
        background: #b10000;
        color: #fff;
      }


    </style>

</head>
<body>
  <!-- NAVBAR -->
  <?php include "includes/topnavbar.php" ?>

    <main>
      <div class="container">

        <!-- PRODUCT SECTION -->
        <div class="section-box">
          <div class="row g-4">
            <!-- Left: Image -->
            <div class="col-lg-5">
              <div class="product-image">
                <!-- <img id="mainProductImage" src="assets/images/CollegeBlouse.jpg" alt="College Blouse"> -->
                <img id="mainProductImage" src="<?= image($images[0] ?? null) ?>" alt="Product Image">
              </div>
            </div>

            <!-- Right: Info -->
            <div class="col-lg-7 product-info">
              <h3><?= htmlspecialchars($name) ?></h3>
              <p class="text-muted">Short Description</p>

              <!-- Thumbnails -->
              <div class="d-flex gap-2 mb-3">
                <?php foreach ($images as $imgBlob): ?>
                    <img src="<?= image($imgBlob) ?>" class="thumb-img" data-src="<?= image($imgBlob) ?>" alt="Product Image">
                <?php endforeach; ?>
              </div>

              <h4 id="productPrice"></h4>

              <?php
                $productStock = 0;
                if ($variationData['success'] && !empty($variationData['data'])):
                ?>
                  <!-- Variation -->
                  <div class="mb-3">
                    <label class="fw-bold d-block mb-2">Select Variation</label>
                    <div class="d-flex flex-wrap gap-2">
                      <?php foreach ($variationData['data'] as $index => $variation): ?>
                        <?php $isOutofStock = $variation['stock'] <= 0;
                              $productStock = $productStock +  $variation['stock'];?>
                        <button
                          type="button" 
                          class="btn btn-outline-dark var-btn" 
                          data-id="<?= htmlspecialchars($variation['id']) ?>"
                          data-price="<?= htmlspecialchars($variation['price']) ?>"
                          data-stock="<?= htmlspecialchars($variation['stock']) ?>"
                          <?= $isOutofStock ? 'disabled style="opacity:0.6; cursor:not-allowed;"' : '' ?>
                        >
                          <?= htmlspecialchars($variation['name']) ?>
                        </button>
                      <?php endforeach; ?>
                    </div>
                  </div>
              <?php else: ?>
                <p class="text-muted">No variations available for this product.</p>
              <?php endif; ?>


               <!-- Quantity Selector & Stock-->
              <div class="quantity-selector d-none">
                <label for="quantity">Quantity</label>
                <button type="button" id="decreaseBtn" class="qty-btn" onclick="decreaseQty()">-</button>
                <input type="number" id="quantity" value="1" min="1">
                <button type="button" id="increaseBtn" class="qty-btn" onclick="increaseQty()">+</button>
                <span class= "text-muted mx-3" id="productStock">Select a variation</label>
              </div>
              <?php if ($productStock <= 0){ ?>
                  <div class="text-center mt-2 p-2 border rounded" style="background: #fff0f0;">
                      <i class="bi bi-x-circle" style="font-size: 2rem; color: #d50f0f;"></i>
                      <h5 class="mt-1 text-danger fw-bold">Out of Stock</h5>
                      <p class="text-muted">This product is currently unavailable. Please check back later.</p>
                  </div>
              <?php } elseif ($_SESSION['loggedIn'] && isset($_SESSION['user_id'])){?>
                <!-- Buttons -->
                <button type="button" class="btn btn-buy">
                  <span><i class="bi bi-bag"></i> Buy this item</span>
                  <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" id="buySpinner"></span>
                </button>

                <button type="button" class="btn btn-cart">Add to cart</button>  
                
              <?php } else { ?>
                <!-- Buttons -->
                <a href="signIn.php"type="button" class="btn btn-buy">Log In to buy</a>
              <?php } ?>
            </div>
          </div>
        </div>

        <!-- DESCRIPTION SECTION -->
      
        <div class="section-box desc-box">
          <h5 class="">Description</h5>
          <div class = "m-2">
            <?php echo $description ?>
          </div>

        </div>
        <!-- <div class="section-box desc-box">
          <h5 class="">Description</h5>
          <p>The Women’s Classic Fit College Uniform Blouse is designed to combine comfort, durability, and a polished appearance, making it the perfect choice for everyday campus wear. Made from premium cotton fabric, this blouse ensures breathability and ease of movement while maintaining a professional look that meets academic standards.</p>
          <ul>
            <li><strong>Style:</strong> Women’s Classic Fit College Uniform Blouse</li>
            <li><strong>Material:</strong> Premium Cotton Fabric</li>
            <li><strong>Color:</strong> Classic White</li>
            <li><strong>Fit:</strong> Regular fit for all-day comfort</li>
            <li><strong>Ideal For:</strong> Daily school wear, formal academic settings, and uniform requirements</li>
            <strong>Design Features:</strong>
            <li>Short sleeves for breathable comfort</li>
            <li>Notched collar for a neat, professional look</li>
            <li>Button-down front closure</li>
            <li>Tailored seams for a polished finish</li>
          </ul>
        </div> -->

        <!-- DESCRIPTION SECTION -->
        <!-- <div class="section-box desc-box">
          <div class="accordion" id="productDescriptionAccordion">
            <div class="accordion-item">
              <h2 class="accordion-header" id="headingDescription">
                <button class="accordion-button collapsed fw-bold" type="button" 
                        data-bs-toggle="collapse" 
                        data-bs-target="#collapseDescription" 
                        aria-expanded="false" 
                        aria-controls="collapseDescription">
                  Description
                </button>
              </h2>
              <div id="collapseDescription" class="accordion-collapse collapse" 
                  aria-labelledby="headingDescription" 
                  data-bs-parent="#productDescriptionAccordion">
                <div class="accordion-body">
                  <p>The Women’s Classic Fit College Uniform Blouse is designed to combine comfort, durability, and a polished appearance, making it the perfect choice for everyday campus wear. Made from premium cotton fabric, this blouse ensures breathability and ease of movement while maintaining a professional look that meets academic standards.</p>
                  <ul>
                    <li><strong>Style:</strong> Women’s Classic Fit College Uniform Blouse</li>
                    <li><strong>Material:</strong> Premium Cotton Fabric</li>
                    <li><strong>Color:</strong> Classic White</li>
                    <li><strong>Fit:</strong> Regular fit for all-day comfort</li>
                    <li><strong>Ideal For:</strong> Daily school wear, formal academic settings, and uniform requirements</li>
                    <strong>Design Features:</strong>
                    <li>Short sleeves for breathable comfort</li>
                    <li>Notched collar for a neat, professional look</li>
                    <li>Button-down front closure</li>
                    <li>Tailored seams for a polished finish</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div> -->

        <!-- YOU MIGHT ALSO LIKE -->
        <div class="section-box">
          <h4 class="mb-3"><strong>You might also like</strong></h4>
          
          <div class="scroll-row">
            <!-- Product Card: College Skirt -->
            <div class="product-card h-100">
              <img src="assets/images/CollegeSkirt.jpg" alt="College Skirt" class="img-fluid">
              <div class="product-info">
                <h6 class="product-title">College Skirt</h6>
                <div class="price-row">
                  <p class="product-price">₱315.00</p>
                  <div class="buttons">
                    <button class="btn btn-danger btn-sm">Buy</button>
                    <button class="btn btn-outline-danger btn-sm">
                      <i class="bi bi-cart-plus"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Product Card: PE Uniform -->
            <div class="product-card h-100">
              <img src="assets/images/CollegePE.jpg" alt="PE Uniform" class="img-fluid">
              <div class="product-info">
                <h6 class="product-title">PE Uniform</h6>
                <div class="price-row">
                  <p class="product-price">₱400.00</p>
                  <div class="buttons">
                    <button class="btn btn-danger btn-sm">Buy</button>
                    <button class="btn btn-outline-danger btn-sm">
                      <i class="bi bi-cart-plus"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Product Card: ID Lace -->
            <div class="product-card h-100">
              <img src="assets/images/CollegePE.jpg" alt="ID Lace" class="img-fluid">
              <div class="product-info">
                <h6 class="product-title">ID Lace</h6>
                <div class="price-row">
                  <p class="product-price">₱70.00</p>
                  <div class="buttons">
                    <button class="btn btn-danger btn-sm">Buy</button>
                    <button class="btn btn-outline-danger btn-sm">
                      <i class="bi bi-cart-plus"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Product Card: Jute Bag -->
            <div class="product-card h-100">
              <img src="assets/images/CollegePE.jpg" alt="Jute Bag" class="img-fluid">
              <div class="product-info">
                <h6 class="product-title">Jute Bag</h6>
                <div class="price-row">
                  <p class="product-price">₱120.00</p>
                  <div class="buttons">
                    <button class="btn btn-danger btn-sm">Buy</button>
                    <button class="btn btn-outline-danger btn-sm">
                      <i class="bi bi-cart-plus"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Product Card: Vacuum Tumbler -->
            <div class="product-card h-100">
              <img src="assets/images/CollegePE.jpg" alt="Vacuum Tumbler" class="img-fluid">
              <div class="product-info">
                <h6 class="product-title">Vacuum Tumbler</h6>
                <div class="price-row">
                  <p class="product-price">₱250.00</p>
                  <div class="buttons">
                    <button class="btn btn-danger btn-sm">Buy</button>
                    <button class="btn btn-outline-danger btn-sm">
                      <i class="bi bi-cart-plus"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>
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

    <!-- Bootstrap CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        const notyf = new Notyf({
            duration: 2000,
            position: {
                x: 'right',
                y: 'top',
            },
            ripple: true,
            dismissible: false
        });

        function notyfAlert(type, message) {
            if (type === "success") {
                notyf.success(message);
            } else if (type === "error") {
                notyf.error(message);
            } else {
                notyf.open({
                    type: type,
                    message: message
                });
            }
        }
    </script>

    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const varBtns = document.querySelectorAll('.var-btn');
        const priceEl = document.getElementById('productPrice');
        const stockEl = document.getElementById('productStock');
        const qtySelector = document.querySelector('.quantity-selector');
        const qty = document.getElementById("quantity");

        // Variation button handler
        varBtns.forEach(btn => {
          btn.addEventListener('click', function () {
            varBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const price = this.dataset.price;
            const stock = this.dataset.stock;
            const onSale = this.dataset.status;

            qtySelector.classList.remove('d-none');

            qty.value = 1;
            
            if (price) priceEl.textContent = "₱" + price ;

            if (stock > 0) {
              stockEl.textContent = stock  + " stocks available";
            } else {
              stockEl.textContent = "Out of stock";
            }
          });
        });

        // Thumbnail switcher
        const mainImage = document.getElementById('mainProductImage');
        const thumbs = document.querySelectorAll('.thumb-img');

        thumbs.forEach(thumb => {
          thumb.addEventListener('click', () => {
            mainImage.src = thumb.dataset.src;
            thumbs.forEach(t => t.classList.remove('active'));
            thumb.classList.add('active');
          });
        });

        if (thumbs.length > 0) thumbs[0].classList.add('active');
      });

      const increaseBtn = document.getElementById('increaseBtn');
      const decreaseBtn = document.getElementById('decreaseBtn');

      // Quantity functions
      function increaseQty() {
        let selectedVar = document.querySelector('.var-btn.active');
        let stock = selectedVar.dataset.stock;
        let qty = document.getElementById("quantity");
        if (stock <= parseInt(qty.value)) {
          increaseBtn.disabled = true;
          return;
        }
        qty.value = parseInt(qty.value) + 1;
        console.log(qty.value);
      }

      function decreaseQty() {
        let qty = document.getElementById("quantity");
        if (parseInt(qty.value) > 1) {
          if (increaseBtn.disabled){
            increaseBtn.disabled = false;
          }
          qty.value = parseInt(qty.value) - 1;
        }
      }

      const qty = document.getElementById("quantity");
      // Input Quantity
      qty.addEventListener("blur", function() {
        console.log("User left the input field with value:", qty.value);
        checkQuantity(qty.value);
      });

      function checkQuantity(value) {
        let selectedVar = document.querySelector('.var-btn.active');
        let stock = selectedVar.dataset.stock;
        if (value <= 0) {
          notyf.error("Quantity must be at least 1");
          qty.value = 1;
        }

        if (value > parseInt(stock)){
          notyf.error("No enough stocks.");
          qty.value = 1;
        }
      }


    </script>

    <!-- Add to Cart -->
      <script>
        document.addEventListener('DOMContentLoaded', function () {
          const addToCartBtn = document.querySelector('.btn-cart');

          if (!addToCartBtn) return;

          addToCartBtn.addEventListener('click', function () {

            const selectedVariation = document.querySelector('.var-btn.active');
            const quantity = document.getElementById('quantity').value;
            const quantityField = document.getElementById('quantity');

            if (!selectedVariation) {
              notyfAlert('error', 'Please select a variation.');
              return;
            }
            const variationId = selectedVariation.dataset.id;

            fetch('../api/cart/addToCart.php', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
              },
              body: JSON.stringify({
                variation_id: variationId,
                quantity: quantity
              })
            })
            .then(response => response.json())
            .then(data => {
                  if (data.success) {
                    notyfAlert("success", data.message || 'Item added to cart!');
                  } else {
                    notyfAlert("error", data.message || 'Failed to add to cart.');
                    quantityField.value = 1;
                  }
                })
                .catch(error => {
                  console.error('Error:', error);
                  notyfAlert("error", error || 'Failed to add to cart.');
                });
              });
            });
      </script>

    <!-- Buy Now -->
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const buyNowBtn = document.querySelector('.btn-buy');
        const buySpinner = document.getElementById('buySpinner');

        if (!buyNowBtn) return;

        buyNowBtn.addEventListener('click', function () {
          const selectedVariation = document.querySelector('.var-btn.active');
          const quantity = document.getElementById('quantity').value;

          if (!selectedVariation) {
            notyfAlert('error', 'Please select a variation first.');
            return;
          }

          buyNowBtn.disabled = true;
          buySpinner.classList.remove('d-none');

          const variationId = selectedVariation.dataset.id;

          fetch('../api/order/buyNow.php', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
            },
            body: JSON.stringify({
              variation_id: variationId,
              quantity: quantity
            })
          })
          .then(response => response.json())
          .then(data => {
            if (data.success && data.redirect) {
              window.location.href = data.redirect;
            } else {
              notyfAlert("error", data.message || 'Something went wrong. Please try again.');
            }
          })
          .catch(error => {
            console.error('Error:', error);
            notyfAlert("error", 'Unable to proceed. Try again later.');
            buyNowBtn.disabled = false;
            buySpinner.classList.add('d-none');
          });
        });
      });

    </script>


    <?php include __DIR__ . '/../config/alerts.php'; ?>
</body>
</html>