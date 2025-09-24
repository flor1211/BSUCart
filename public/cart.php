<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BSU Cart | Your Cart</title>

  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  
  <link rel="stylesheet" href="assets/css/pages.css">

  <style>
    .btn {
      background: rgb(220, 53, 69);
      color: #fff;
    }
    .btn:hover {
      background: #fff;
      color: rgb(220, 53, 69);
      border: 1px solid rgb(220, 53, 69);
    }

    /* Cart page styling */
    .cart-container {
      max-width: 1100px;
      margin: 40px auto;
      padding: 24px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .cart-container h2 {
      font-size: 24px;
      font-weight: bold;
      margin-bottom: 8px;
    }

    .cart-container p {
      color: #666;
      margin-bottom: 24px;
    }

    .cart-table {
      width: 100%;
      border-collapse: collapse;
    }

    .cart-table th {
      text-align: left;
      font-weight: bold;
      padding: 12px;
      border-bottom: 2px solid #ddd;
    }

    .cart-table td {
      padding: 12px;
      border-bottom: 1px solid #eee;
      vertical-align: middle;
    }

    .cart-table img {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 8px;
      margin-right: 12px;
    }

    .cart-product {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    .cart-product-details {
      font-size: 14px;
      color: #444;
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

    .remove-btn {
      background: rgb(220, 53, 69);
      color: #fff;
      border: none;
      padding: 6px 10px;
      border-radius: 6px;
      cursor: pointer;
    }
    .remove-btn:hover {
      background: #fff;
      color: rgb(220, 53, 69);
      border: 1px solid rgb(220, 53, 69);
    }

    /* Summary area */
    .cart-summary {
      margin-top: 24px;
      text-align: right;
      font-weight: bold;   
    }
    .cart-summary p {
      font-size: 16px;
      margin: 0;
      color: #444;
    }
    .cart-summary strong {
      font-size: 25px;
      color: black;
    }

    /* Actions */
    .cart-actions {
      display: flex;
      justify-content: space-between; /* left = continue, right = checkout */
      align-items: center;
      margin-top: 25px;
      margin-bottom: 30px;
      flex-wrap: wrap; /* STACK BUTTONS ON SMALL SCREENS */
      gap: 10px;
    }

    .cart-actions .btn {
      background: rgb(220, 53, 69);
      color: #fff;
      padding: 8px 20px;  /* smaller button */
      font-size: 14px;
      border-radius: 6px;
      transition: 0.3s;
    }

    .cart-actions .btn:hover {
      background: #fff;
      color: rgb(220, 53, 69);
      border: 1px solid rgb(220, 53, 69);
    }

    .continue-link {
      color: rgb(220, 53, 69);
      text-decoration: none;
      font-weight: bold;
    }
    .continue-link:hover {
      text-decoration: underline;
    }

    /* Tablet */
    @media (max-width: 768px) {
      .cart-product img {
        width: 60px;
        height: 60px;
      }
      .cart-product-details {
        font-size: 13px;
      }
      .cart-table th, .cart-table td {
        font-size: 14px;
        padding: 8px;
      }
      .quantity-selector input {
        width: 50px;
      }
    }

    /* Mobile */
    @media (max-width: 576px) {
      .cart-actions {
        justify-content: space-between; /* stay left+right even on mobile */
        flex-direction: row;
        align-items: center;
      }
      .cart-actions a.btn {
        width: auto; /* not full width */
        text-align: center;
      }
      .cart-summary {
        text-align: right; /* fix: align to right sa mobile */
      }

      .cart-summary strong {
        font-size: 20px;
        margin: 0;
      }
      .cart-summary p {
        font-size: 15px;
        margin: 0;
      }
      .cart-product {
        flex-direction: column;
        align-items: flex-start;
      }
    }

    /* Default: desktop visible, mobile hidden */
    .desktop-cart { display: block; }
    .mobile-cart { display: none; padding: 0 20px;}

    /* Pag phone view (max 576px), itatago desktop at ipapakita mobile */
    @media (max-width: 576px) {
      .desktop-cart { display: none; }
      .mobile-cart { display: block; }
    }

    /* Mobile card style */
    .cart-card {
      background: #fff;
      border-radius: 12px;
      padding: 15px;
      margin-bottom: 15px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.08);
    }

    .cart-card .price,
    .cart-card .total {
      font-size: 14px;
      margin: 6px 0;
    }

    /* --- Mobile Cart Layout Fix (Step 2) --- */
    @media (max-width: 576px) {
      .mobile-cart .cart-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 12px;
      }

      /* Product image sa kaliwa */
      .mobile-cart .cart-card img {
        width: 70px;
        height: 70px;
        border-radius: 8px;
        object-fit: cover;
        flex-shrink: 0;
      }

      /* Product details */
      .mobile-cart .cart-details {
        flex: 1;
        font-size: 13px;
        color: #000000ff;
      }

      .mobile-cart .cart-details p {
        margin: 2px 0;
        line-height: 1.2;
      }

      .mobile-cart .cart-details strong {
        font-size: 14px;
        color: rgba(6, 6, 6, 1);
      }

      .mobile-cart .cart-actions-inline {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
      }

      .mobile-cart .quantity-selector {
        margin: 0;
        gap: 3px;
      }

      .mobile-cart .quantity-selector input {
        width: 40px;
        text-align: center;
        padding: 5px;
        border: 1px solid #ccc;
        border-radius: 6px;
      }

      .mobile-cart .remove-btn {
        padding: 4px 8px;
        font-size: 12px;
        margin-left: auto;
      }
    }

    .mobile-cart h2 {
      font-size: 20px;
      font-weight: bold;
      margin-top: 20px;
      margin-bottom: 4px;
    }

  </style>
</head>

<body>
  <!-- NAVBAR -->
  <?php include "includes/topnavbar.php" ?>

  <!-- DESKTOP VIEW -->
<main class="desktop-cart">
  <div class="cart-container">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h2 class="mb-1">Your Cart</h2>
        <p class="mb-0">You have 4 products in your cart</p>
      </div>
      <div>
        <button class="btn btn-danger">
          <i class="bi bi-trash"></i> Clear Cart
        </button>
      </div>
    </div>
    <div class="table-responsive">
      <table class="table cart-table">
        <thead>
          <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>
              <div class="cart-product">
                <img src="assets/images/unif_blouse.jpg" alt="Product">
                <div class="cart-product-details">
                  <strong>Women’s Classic Fit College Uniform Blouse</strong><br>
                  Color: Classic White <br>
                  Size: Medium
                </div>
              </div>
            </td>
            <td>₱380.00</td>
            <td>
              <div class="quantity-selector">
                <button type="button" class="qty-btn" onclick="decreaseQty(this)">-</button>
                <input type="number" value="1" min="1">
                <button type="button" class="qty-btn" onclick="increaseQty(this)">+</button>
              </div>
            </td>
            <td>₱380.00</td>
            <td><button class="remove-btn"><i class="bi bi-trash"></i></button></td>
          </tr>

          <tr>
            <td>
              <div class="cart-product">
                <img src="assets/images/unif_skirt.jpg" alt="Product">
                <div class="cart-product-details">
                  <strong>Women’s Classic Fit College Uniform Skirt</strong><br>
                  Color: Red <br>
                  Size: Medium
                </div>
              </div>
            </td>
            <td>₱230.00</td>
            <td>
              <div class="quantity-selector">
                <button type="button" class="qty-btn" onclick="decreaseQty(this)">-</button>
                <input type="number" value="1" min="1">
                <button type="button" class="qty-btn" onclick="increaseQty(this)">+</button>
              </div>
            </td>
            <td>₱230.00</td>
            <td><button class="remove-btn"><i class="bi bi-trash"></i></button></td>
          </tr>

          <tr>
            <td>
              <div class="cart-product">
                <img src="assets/images/bsu_notebook.jpg" alt="Product">
                <div class="cart-product-details">
                  <strong>BSU Premium College Notebook</strong><br>
                  Color: Black
                </div>
              </div>
            </td>
            <td>₱300.00</td>
            <td>
              <div class="quantity-selector">
                <button type="button" class="qty-btn" onclick="decreaseQty(this)">-</button>
                <input type="number" value="1" min="1">
                <button type="button" class="qty-btn" onclick="increaseQty(this)">+</button>
              </div>
            </td>
            <td>₱300.00</td>
            <td><button class="remove-btn"><i class="bi bi-trash"></i></button></td>
          </tr>

          <tr>
            <td>
              <div class="cart-product">
                <img src="assets/images/ballpen.jpg" alt="Product">
                <div class="cart-product-details">
                  <strong>BSU Premium College Ballpen</strong><br>
                  Color: Classic White
                </div>
              </div>
            </td>
            <td>₱110.00</td>
            <td>
              <div class="quantity-selector">
                <button type="button" class="qty-btn" onclick="decreaseQty(this)">-</button>
                <input type="number" value="1" min="1">
                <button type="button" class="qty-btn" onclick="increaseQty(this)">+</button>
              </div>
            </td>
            <td>₱110.00</td>
            <td><button class="remove-btn"><i class="bi bi-trash"></i></button></td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="cart-summary">
      <p><strong>Sub Total: ₱1020.00</strong></p>
      <p>Excl. Handling Charge</p>
    </div>

    <div class="cart-actions">
      <a href="products.php" class="continue-link"><i class="bi bi-arrow-left-square"></i>   Continue Shopping</a>
      <a href="#" class="btn">GO TO CHECKOUT</a>
    </div>
  </div>
</main>


<main>
  <!-- Mobile Cart -->
  <section class="mobile-cart">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h2 class="mb-1">Your Cart</h2>
        <p class="mb-0">You have 4 products in your cart</p>
      </div>
      <div>
        <button class="btn btn-danger btn-sm">
          <i class="bi bi-trash"></i> Clear Cart
        </button>
      </div>
    </div>

    <!-- Product 1 -->
    <div class="cart-card">
      <img src="assets/images/unif_blouse.jpg" alt="Blouse">
      <div class="cart-details">
        <p><strong>Women's Classic Fit College Uniform Blouse</strong></p>
        <p>Color: Classic White</p>
        <p>Size: Medium</p>
        <p>₱380.00</p>
      </div>
      <div class="cart-actions-inline">
        <button class="remove-btn"><i class="bi bi-trash"></i></button>
        <div class="quantity-selector">
          <button class="qty-btn">-</button>
          <input type="number" value="1">
          <button class="qty-btn">+</button>
        </div>
      </div>
    </div>

    <!-- Product 2 -->
    <div class="cart-card">
      <img src="assets/images/unif_skirt.jpg" alt="Skirt">
      <div class="cart-details">
        <p><strong>Women's Classic Fit College Uniform Skirt</strong></p>
        <p>Color: Red</p>
        <p>Size: Medium</p>
        <p>₱230.00</p>
      </div>
      <div class="cart-actions-inline">
        <button class="remove-btn"><i class="bi bi-trash"></i></button>
        <div class="quantity-selector">
          <button class="qty-btn">-</button>
          <input type="number" value="1">
          <button class="qty-btn">+</button>
        </div>
      </div>
    </div>

    <!-- Product 3 -->
    <div class="cart-card">
      <img src="assets/images/bsu_notebook.jpg" alt="Notebook">
      <div class="cart-details">
        <p><strong>BSU Premium College Notebook – Classic Ruled Edition</strong></p>
        <p>Color: Black</p>
        <p>₱300.00</p>
      </div>
      <div class="cart-actions-inline">
        <button class="remove-btn"><i class="bi bi-trash"></i></button>
        <div class="quantity-selector">
          <button class="qty-btn">-</button>
          <input type="number" value="1">
          <button class="qty-btn">+</button>
        </div>
      </div>
    </div>

    <!-- Product 4 -->
    <div class="cart-card">
      <img src="assets/images/ballpen.jpg" alt="Ballpen">
      <div class="cart-details">
        <p><strong>BSU Premium College Ballpen with Case – Fine Point Edition</strong></p>
        <p>Color: Classic White</p>
        <p>₱110.00</p>
      </div>
      <div class="cart-actions-inline">
        <button class="remove-btn"><i class="bi bi-trash"></i></button>
          <div class="quantity-selector">
            <button type="button" class="qty-btn" onclick="decreaseQty()">-</button>
            <input type="number" id="quantity" value="1" min="1">
            <button type="button" class="qty-btn" onclick="increaseQty()">+</button>
          </div>
      </div>

    </div>

    <div class="cart-summary">
      <p><strong>Sub Total:</strong> ₱1020.00</p>
      <p>Excl. Handling Charge</p>
    </div>

    <div class="cart-actions">
      <a href="products.php" class="continue-link">← Continue Shopping</a>
      <a href="#" class="btn">GO TO CHECKOUT</a>
    </div>

  </section>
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
      document.addEventListener('DOMContentLoaded', function () {
        const sizeBtns = document.querySelectorAll('.size-btn');
        const priceEl = document.getElementById('productPrice');

        // Size button handler
        sizeBtns.forEach(btn => {
          btn.addEventListener('click', function () {
            sizeBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const price = this.dataset.price;
            if (price) priceEl.textContent = "₱" + price + ".00";
          });
        });

        // Buy / Add buttons
        const buyBtn = document.querySelector('.btn-buy');
        const cartBtn = document.querySelector('.btn-cart');

        if (buyBtn) buyBtn.addEventListener('click', function () {
          const active = document.querySelector('.size-btn.active');
          const size = active ? active.textContent.trim() : 'N/A';
          alert('Proceeding to buy — Size: ' + size + ' — ' + priceEl.textContent);
        });

        if (cartBtn) cartBtn.addEventListener('click', function () {
          const active = document.querySelector('.size-btn.active');
          const size = active ? active.textContent.trim() : 'N/A';
          alert('Added to cart — Size: ' + size + ' — ' + priceEl.textContent);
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

      // Quantity functions
        function increaseQty() {
          let qty = document.getElementById("quantity");
          qty.value = parseInt(qty.value) + 1;
        }

        function decreaseQty() {
          let qty = document.getElementById("quantity");
          if (parseInt(qty.value) > 1) {
            qty.value = parseInt(qty.value) - 1;
          }
        }

    </script>
</body>
</html>
