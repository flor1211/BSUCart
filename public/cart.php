<?php
  session_start();

  include "includes/session.php";


  // echo "<pre>";
  // print_r ($_SESSION);
  // echo "</pre>";

  require_once __DIR__ . '/../controllers/CartController.php';
  require_once __DIR__ . '/../config/helpers.php';
  
  if (!isset($_SESSION['user_id'])) {
      header("Location: signIn.php");
      exit();
  }

  $userID = $_SESSION['user_id'];

  $cartController = new CartController();
  $items = $cartController->fetchCartItems($userID);

  // if (!$items['success']){
  //     echo $items['message'];
  //     return;
  // }

  // echo "<pre>";
  // print_r ($items);
  // echo "</pre>";

?>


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

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Notyf -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
  <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>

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

    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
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
        <?php
          $count= 0;
          if (!empty($items['data'])):
            foreach ($items['data'] as $item):
              $count += 1;
            endforeach; 
          endif
        ?>
        <p class="mb-0">You have <?= $count ?> product/s in your cart</p>
      </div>
      <div>
        <?php
          if (!empty($items['data'])):
        ?>
        <button class="btn btn-danger">
          <i class="bi bi-trash"></i> Clear Cart
        </button>
        <?php endif; ?>
      </div>
    </div>
    <div class="table-responsive">
      <table class="table cart-table">
        <?php
          $grandTotal = 0;
          if (!empty($items['data'])):
        ?>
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
        <?php
            foreach ($items['data'] as $item):
                $total = $item['variation_price'] * $item['quantity'];
                $grandTotal += $total;
        ?>
          <tr>
            <td>
              <div class="cart-product">
                <img src="<?= image($item['product_image']) ?>" alt="<?= $item['product_name'] ?>">
                <div class="cart-product-details">
                  <strong><?= $item['product_name'] ?></strong><br>
                  Variation: <?= $item['variation_name'] ?>
                </div>
              </div>
            </td>
            <td>₱ <?= number_format($item['variation_price'], 2) ?></td>
            <td>
              <div class="quantity-selector" data-item-id="<?= $item['items_id'] ?>">
                <button type="button" class="qty-btn qty-decrease">-</button>
                <input type="number" class="qty-input" value="<?= $item['quantity'] ?>" min="1" data-item-id="<?= $item['items_id'] ?>">
                <button type="button" class="qty-btn qty-increase">+</button>
              </div>
            </td>

            <td>₱ <?= number_format($total, 2) ?> </td>
            <td><button class="remove-btn" data-item-id="<?= $item['items_id'] ?>"><i class="bi bi-trash"></i></button></td>

          </tr>
          <?php
              endforeach;
            else:
          ?>
              <tr>
                <td colspan="5" class="text-center text-muted py-5">
                  <h4>No items in your cart</h4>
                  <a href="products.php" class="btn mt-3">Explore Products</a>
                </td>
              </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <?php
      if (!empty($items['data'])):
    ?>
      <div class="cart-summary">

        <p class="grandTotal"  ><strong>₱ <?= number_format($grandTotal, 2) ?></strong></p>
        <p>Excl. Handling Charge</p>
      </div>

      <div class="cart-actions">
        <a href="products.php" class="continue-link"><i class="bi bi-arrow-left-square"></i>  Continue Shopping</a>
        <a href="checkout/checkout.php" class="btn">GO TO CHECKOUT</a>

      </div>
    <?php endif; ?>
  </div>
</main>

  <!-- MOBILE VIEW -->
<main>
  <section class="mobile-cart">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <?php
          $count= 0;
          if (!empty($items['data'])):
            foreach ($items['data'] as $item):
              $count += 1;
            endforeach; 
          endif
        ?>
        <h2 class="mb-1">Your Cart</h2>
        <p class="mb-0">You have <?= $count ?> product/s in your cart</p>
      </div>
      <div>
        <button class="btn btn-danger btn-sm">
          <i class="bi bi-trash"></i> Clear Cart
        </button>
      </div>
    </div>
    <div id="mobile-cart-items">
        <?php
          $grandTotalMobile = 0;
          if (!empty($items['data'])):
            foreach ($items['data'] as $item): 
                $total = $item['variation_price'] * $item['quantity'];
                $grandTotalMobile += $total;
        ?>
        <!-- Product 1 -->
        <div class="cart-card">
          <img src="<?= image($item['product_image']) ?>" alt="<?= $item['product_name'] ?>">
          <div class="cart-details">
            <p><strong><?= $item['product_name'] ?></strong></p>
            <p>Variation: <?= $item['variation_name'] ?></p> 
            <p>₱ <?= number_format($item['variation_price'], 2) ?></p>
          </div>
          <div class="cart-actions-inline">
            <button class="remove-btn" data-item-id="<?= $item['items_id'] ?>"><i class="bi bi-trash"></i></button>

            <div class="quantity-selector">
                <button type="button" class="qty-btn qty-decrease">-</button>
                <input type="number" class="qty-input" value="<?= $item['quantity'] ?>" min="1" data-item-id="<?= $item['items_id'] ?>">
                <button type="button" class="qty-btn qty-increase">+</button>
            </div>
          </div>
        </div>
      <?php
          endforeach;
        else:
      ?>
        <div class="text-center text-muted py-5">
          <h4>No items in your cart</h4>
          <a href="products.php" class="btn mt-3">Explore Product</a>
        </div>
      <?php endif; ?>
    </div>



    </div>

    <div class="cart-summary">
      <p class="grandTotal" ><strong>₱ <?= number_format($grandTotalMobile, 2) ?></strong></p>
      <p>Excl. Handling Charge</p>
    </div>

    <div class="cart-actions">
      <a href="products.php" class="continue-link">  Continue Shopping</a>
      <a href="checkout/checkout.php" class="btn">GO TO CHECKOUT</a>
    </div>

  </section>
</main>

  <!-- Botton Navbar -->
  <!-- <?php include "includes/botnavbar.php" ?> -->

  <!-- FOOTER -->
  <footer class="footer text-white mt-auto d-flex justify-content-center align-items-center">
    <p class="mb-0">&copy; 2025 BSU Cart. All rights reserved.</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

  <script>
      const notyf = new Notyf({
          duration: 4000,
          position: {
              x: 'right',
              y: 'top'
          },
          ripple: true,
          dismissible: false
      });
  </script>


  <!-- Update Quantity -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      // Handle increase quantity
      document.querySelectorAll('.qty-increase').forEach(btn => {
        btn.addEventListener('click', () => {
          const container = btn.closest('.quantity-selector');
          const input = container.querySelector('.qty-input');
          let qty = parseInt(input.value);
          qty++;
          input.value = qty;
          updateQuantity(input.dataset.itemId, qty);
        });
      });

      // Handle decrease quantity
      document.querySelectorAll('.qty-decrease').forEach(btn => {
        btn.addEventListener('click', () => {
          const container = btn.closest('.quantity-selector');
          const input = container.querySelector('.qty-input');
          let qty = parseInt(input.value);
          if (qty > 1) {
            qty--;
            input.value = qty;
            updateQuantity(input.dataset.itemId, qty);
          }
        });
      });

      // Handle manual input change
      document.querySelectorAll('.qty-input').forEach(input => {
        input.addEventListener('change', () => {
          let qty = parseInt(input.value);
          if (isNaN(qty) || qty < 1) {
            qty = 1;
            input.value = qty;
          }
          updateQuantity(input.dataset.itemId, qty);
        });
      });

      function updateQuantity(itemId, quantity) {
        fetch('../api/cart/updateQuantity.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: `item_id=${encodeURIComponent(itemId)}&quantity=${encodeURIComponent(quantity)}`,
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // location.reload(); 
            const container = document.querySelector(`.quantity-selector[data-item-id="${itemId}"]`);
            
            if (container) {
              const row = container.closest('tr');
              if (row) {
                const total = row.querySelector('td:nth-child(4)');
                if (total) {
                  total.textContent = '₱ ' + (quantity * parseFloat(row.querySelector('td:nth-child(2)').textContent.replace('₱', '').trim())).toFixed(2);
                }
              }

              let newGrandTotal = 0;
              document.querySelectorAll('.cart-table tbody tr').forEach(tr => {
                  const totalText = tr.querySelector('td:nth-child(4)').textContent;
                  const totalValue = parseFloat(totalText.replace('₱', '').trim());
                  newGrandTotal += totalValue;
              
              });

              const grandTotalEl = document.querySelectorAll('.grandTotal strong');
              grandTotalEl.forEach(el => {
                el.textContent = '₱ ' + newGrandTotal.toFixed(2);
              }); 

            }

          } else {
            notyf.error("Failed to update quantity. Try again!");
          }
        })
        .catch(error => {
          console.error('Error:', error);
          notyf.error("An error occured while updating quantity. Try again!");
        });
      }
    });

  </script>

  <!-- Delete Item -->
  <script>
    document.querySelectorAll('.remove-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const itemId = btn.dataset.itemId;

        if (!itemId) return;

        if (confirm('Are you sure you want to remove this item from your cart?')) {
          fetch('../api/cart/deleteItem.php', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `item_id=${encodeURIComponent(itemId)}`
          })
          .then(res => res.json())
          .then(data => {
            if (data.success) {
              console.log('Item removed');
              location.reload();
            } else {
              notyf.error("Failed to remove item. Try again!");
              console.log('Failed to remove item: ' + data.message);
            }
          })
          .catch(error => {
            console.error('Delete error:', error);
            notyf.error("An error occured while removing item. Try again!");
          });
        }
      });
    });
  </script>


</body>
</html>
