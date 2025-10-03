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
      

      .product-image img {
        width: 100%;
        max-height: 500px;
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

      .size-btn, .btn-buy, .btn-cart {
        cursor: pointer; 
      }

      .size-btn {
        min-width: 50px;
        padding: 8px 14px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s ease;
      }
      .size-btn.active {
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
        background: #f5f5f5;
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
        box-shadow: 0 6px 15px rgba(0,0,0,0.2);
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

      .produc t-card:hover {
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

      .product-card:hover img {
        transform: scale(1.05); 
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
                <img id="mainProductImage" src="assets/images/CollegeBlouse.jpg" alt="College Blouse">
              </div>
            </div>

            <!-- Right: Info -->
            <div class="col-lg-7 product-info">
              <h3>Women’s Classic Fit College Uniform Blouse in Premium Cotton Fabric</h3>
              <p class="text-muted">A timeless staple for campus life, this Classic Fit College Uniform Blouse is crafted from premium cotton fabric for all-day comfort and durability.</p>

              <!-- Thumbnails -->
              <div class="d-flex gap-2 mb-3">
                <img src="assets/images/CollegeBlouse.jpg" class="thumb-img" data-src="assets/images/CollegeBlouse.jpg" alt="College Blouse">
                <img src="assets/images/BlouseSizes.png" class="thumb-img" data-src="assets/images/BlouseSizes.png" alt="Blouse Sizes">
              </div>

              <h4 id="productPrice">₱315.00</h4>

              <!-- Sizes -->
              <div class="mb-3">
                <label class="fw-bold d-block mb-2">Select Size</label>
                <div class="d-flex flex-wrap gap-2">
                  <button type="button" class="btn btn-outline-dark size-btn active" data-price="315">S</button>
                  <button type="button" class="btn btn-outline-dark size-btn" data-price="380">M</button>
                  <button type="button" class="btn btn-outline-dark size-btn" data-price="380">L</button>
                  <button type="button" class="btn btn-outline-dark size-btn" data-price="380">XL</button>
                  <button type="button" class="btn btn-outline-dark size-btn" data-price="415">2XL</button>
                  <button type="button" class="btn btn-outline-dark size-btn" data-price="415">3XL</button>
                  <button type="button" class="btn btn-outline-dark size-btn" data-price="415">4XL</button>
                  <button type="button" class="btn btn-outline-dark size-btn" data-price="485">5XL</button>
                  <button type="button" class="btn btn-outline-dark size-btn" data-price="485">6XL</button>
                  <button type="button" class="btn btn-outline-dark size-btn" data-price="485">Special</button>
                </div>
              </div>

               <!-- Quantity Selector -->
              <div class="quantity-selector">
                <label for="quantity">Quantity</label>
                <button type="button" class="qty-btn" onclick="decreaseQty()">-</button>
                <input type="number" id="quantity" value="1" min="1">
                <button type="button" class="qty-btn" onclick="increaseQty()">+</button>
              </div>

               <!-- Buttons -->
              <button type="button" class="btn btn-buy">Buy this item</button>
              <button type="button" class="btn btn-cart">Add to cart</button>
            </div>
          </div>
        </div>

        <!-- DESCRIPTION SECTION -->
        <div class="section-box desc-box">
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
        </div>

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

    <!-- Bootstrap CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>
</html>