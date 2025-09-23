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

    </style>

</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg py-1">
        <div class="container">
            <a class="navbar-brand nav-link text-white" href="../index.php"><i class="bi bi-cart3"></i> BSU Cart</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#"> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"> About</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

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
            <div class="col-6 col-md-3">
              <div class="card text-center shadow-sm">
                <img src="assets/images/CollegeSkirt.jpg" class="card-img-top" alt="College Skirt">
                <div class="card-body p-2"><small>College Skirt</small></div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="card text-center shadow-sm">
                <img src="assets/images/CollegePE.jpg" class="card-img-top" alt="PE Uniform">
                <div class="card-body p-2"><small>PE Uniforms</small></div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="card text-center shadow-sm">
                <img src="assets/images/CollegeID.jpg" class="card-img-top" alt="ID Lace">
                <div class="card-body p-2"><small>ID Lace</small></div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="card text-center shadow-sm">
                <img src="assets/images/JuteBag.jpg" class="card-img-top" alt="Jute Bag">
                <div class="card-body p-2"><small>Jute Bag</small></div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="card text-center shadow-sm">
                <img src="assets/images/CollegeBottle.jpg" class="card-img-top" alt="College Bottle">
                <div class="card-body p-2"><small>Vacuum Tumbler</small></div>
              </div>
            </div>
            
          </div>
        </div>

      </div>
    </main>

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