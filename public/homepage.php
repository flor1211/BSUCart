<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSU Cart | Home Page</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="assets/css/signstyles.css">

    <style>
      /* ================= HERO (Gray) ================= */

      .hero-section {
        background-color: #E1E1E1;
        padding: 50px 0;
        position: relative;
        z-index: 1;
      }
      .hero-container {
        max-width: 1300px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;
        padding: 0 80px;

      }
      .hero-text {
        flex: 0 0 46%;
        max-width: 480px;
        color: #111;
        position: relative;
        z-index: 2;
      }
      .hero-text h2 {
        font-size: 34px;
        font-weight: 800;
        line-height: 1.05;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        margin-bottom: 18px;
      }
      .hero-text p {
        font-size: 15px;
        color: #333;
        line-height: 1.6;
        margin-bottom: 22px;
        text-align: justify;
      }
      .btn-shop {
        background: #C8102E;
        color: #fff;
        border: none;
        padding: 12px 34px;
        border-radius: 30px;
        font-weight: 700;
        display: inline-block;
        position: relative;
        z-index: 5;
        cursor: pointer;
        text-decoration: none;
      }
      .hero-image {
        flex: 0 0 52%;
        display: flex;
        justify-content: center;
        align-items: center;
        padding-right: 10px;
        position: relative;
        z-index: 1;
      }
      .hero-image img {
        height: 420px;
        width: auto;
        object-fit: contain;
        display: block;
        border-radius: 8px;
      }

      /* ================= SECTION TITLES ================= */
      .section-title {
        text-align: center;
        font-weight: 800;
        margin-top: 36px;
        margin-bottom: 36px;
        letter-spacing: 0.5px;
      }

      /* ================= SHOP BY CATEGORY (White) ================= */
      .shop-category {
        background: #fff;
        padding: 10px 0 10px;
        position: relative;
        z-index: 2;
      }
      .category-row {
        max-width: 1300px;
        margin: 0 auto;
        display: flex;
        gap: 28px;
        justify-content: center;
        flex-wrap: wrap;
      }
      .category-card {
        width: 180px;
        text-align: center;
      }
      .category-card img {
        width: 180px;
        height: 180px;
        object-fit: cover;
        border-radius: 12px;
        box-shadow: 0 8px 18px rgba(0,0,0,0.06);
        display: block;
        margin: 0 auto 10px;
      }
      .category-card p {
        margin: 0;
        font-size: clamp(0.9rem, 1.5vw, 1.1rem);
        color: #111;
        text-align: center;
      }

      /* ================= STUDENTS PICKS ================= */
      .students-picks {
        background: #fff;
        padding: 18px 0 50px;
        position: relative;
        z-index: 2;
        margin-bottom: 0;
      }
      .picks-row {
        max-width: 1300px;
        margin: 0 auto;
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: nowrap;
        overflow-x: auto;
        padding-bottom: 8px;
      }
      .product-card {
        width: 180px;
        text-align: center;
      }

      .product-card p {
        margin: 0;
        font-size: clamp(0.9rem, 1.5vw, 1.1rem);
        color: #111;
        text-align: center;
      }

      .product-card img {
        width: 180px;
        height: 180px;
        object-fit: cover;
        border-radius: 10px;
        box-shadow: 0 8px 18px rgba(0,0,0,0.06);
        display: block;
        margin: 0 auto;
      }

      .view-more {
        display: inline-block;
        background: #C8102E;
        color: #fff;
        padding: 10px 25px;
        border-radius: 20px;
        margin: 40px auto 0;
        position: relative;
        z-index: 5;
        cursor: pointer;
        text-decoration: none;
      }

      /* ================= ABOUT (Cream) ================= */
      .about-cream {
        background: #F7EFE6;
        padding: 44px 80px;
        
      }
      .about-inner {
        max-width: 1300px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;
        padding: 0 20px;
      }
      .about-text {
        flex: 0 0 58%;
        color: #111;
        z-index: 2;
      }
      .about-text h3 {
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 12px;
      }
      .about-text p {
        font-size: 15px;
        line-height: 1.6;
        color: #333;
        margin-bottom: 12px;
        text-align: justify;
      }
      .about-image {
        flex: 0 0 36%;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      .about-image img {
        width: 100%;
        max-width: 320px;
        height: auto;
        display: block;
        border-radius: 8px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.06);
      }

      /* ensure no invisible overlay blocks clicks */
          .about-cream,
          .about-inner,
          .about-text,
          .about-image,
          .about-image img {
          position: relative;
          z-index: 1;
          }

      /* ================= CAMPUSCART (White Footer Section) ================= */
      .campuscart-white {
        background: #fff;
        padding: 50px 90px;
        border-top: 1px solid #eee;
        position: relative;
        z-index: 5;
        
      }
      .cart-inner {
        max-width: 1300px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.3fr 1fr 1fr 1fr;
        gap: 36px;
      }
      .cart-left h4 {
        font-weight: 800;
        margin-top: 10px;
      }
      .cart-left p {
        font-size: 14px;
        color: #444;
        margin: 10px 0 14px;
        line-height: 1.5;
        text-align: justify;
      }
      .cart-logo {
        width: 70px;
        height: auto;
      }
      .cart-social a {
        font-size: 18px;
        margin-right: 10px;
        color: #111;
        transition: color 0.3s ease;
      }
      .cart-social a:hover {
        color: #C8102E;
      }
      .cart-column h5 {
        font-weight: 700;
        margin-bottom: 12px;
      }
      .cart-column ul {
        list-style: none;
        padding: 0;
        margin: 0;
      }
      .cart-column ul li {
        margin-bottom: 8px;
      }
      .cart-column ul li a {
        font-size: 14px;
        text-decoration: none;
        color: #444;
        transition: color 0.3s ease;
      }
      .cart-column ul li a:hover {
        color: #C8102E;
      }
      .cart-column p {
        font-size: 14px;
        color: #444;
        margin-bottom: 8px;
        line-height: 1.5;
        text-align: justify;
      }

      /* ================= RESPONSIVE ================= */
      @media (max-width: 991px) {
        .hero-container { flex-direction: column-reverse; gap: 18px; padding: 0 25px; }
        .hero-text { text-align: center; max-width: 100%; }
        .hero-image img { height: 300px; }

        .hero-text h2 {
          font-size: 25px;
        }

        .hero-text p {
          font-size: 15px;
        }

        /* SHOP BY CATEGORY */
        .category-row { 
          gap: 18px; 
          flex-wrap: nowrap;       
          overflow-x: auto;        
          -webkit-overflow-scrolling: touch; 
          padding: 0 12px;         
        }
        .category-card { 
          flex: 0 0 auto;          
          width: 140px;            /* mas malaki kaysa dati */
          min-width: 140px;        /* para hindi lumiit */
          text-align: center;
        }
        .category-card img { 
          width: 120px; 
          height: 120px; 
          object-fit: cover; 
        }

        /* STUDENT PICKS */
        .picks-row { padding: 0 12px; }
        .product-card { width: 140px; min-width: 140px; }
        .product-card img { width: 120px; height: 120px; }

        /* ABOUT */
        .about-cream { padding: 25px 0;}
        .about-inner { flex-direction: column; text-align: center; gap: 0; }
        .about-text { flex: 1 1 100%; }
        .about-image { margin-top: 18px; flex: 1 1 100%; }
        .about-image img { max-width: 260px; }

        /* CART */
        .campuscart-white {
          padding: 50px 25px;
        }
        .cart-inner { grid-template-columns: 1fr 1fr; gap: 24px; }
      }

      @media (max-width: 600px) {
        .cart-inner { grid-template-columns: 1fr; }
      }

      .hero-image img {
        width: 100%;
        height: auto;
        max-height: 300px;   /* sakto lang sa maliit na screen */
        object-fit: contain; /* para hindi maputol */
      }
      .category-card a {
        display: block;            /* behave like div */
        text-decoration: none;     /* tanggal underline */
        color: inherit;            /* keep original text color */
      }

      .category-card a:hover img {
        transform: scale(1.05);    /* maliit na hover effect (optional) */
        transition: 0.2s ease;
      }
      .product-card a {
        display: block;            /* behave like div */
        text-decoration: none;     /* tanggal underline */
        color: inherit;            /* keep original text color */
      }

      .product-card a:hover img {
        transform: scale(1.05);    /* maliit na hover effect (optional) */
        transition: 0.2s ease;
      }

    </style>

</head>
<body>
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg py-1">
    <div class="container">
      <a class="navbar-brand nav-link text-white" href="../index.php">
        <i class="bi bi-cart3"></i> BSU Cart
      </a>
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
  <!-- HERO SECTION -->
  <section class="hero-section">
    <div class="hero-container">
      
      <div class="hero-text">
        <h2>AFFORDABLE STUDENT ESSENTIALS, RIGHT AT YOUR FINGERTIPS</h2>
        <p>
          Your one-stop campus marketplace for school essentials and student services.
          Discover a wide range of products, from supplies to personal items, all made
          accessible to every BatStateU student with ease and convenience.
        </p>
        <a href="products.php" class="btn-shop">Shop Now</a>
      </div>

      <div class="hero-image">
        <img src="assets/images/rgo-univshop.jpg" alt="University Shop">
      </div>
    </div>
  </section>

  <!-- SHOP BY CATEGORY (white part) -->
  <section class="shop-category">
    <h3 class="section-title">SHOP BY CATEGORY</h3>
    <div class="category-row">
      <div class="category-card">
        <a href="products.php?category=uniform" class="category-link" aria-label="Uniforms & Textile">
          <img src="assets/images/uniform.jpg" alt="Uniforms & Textile">
          <p>Uniforms & Textile</p>
        </a>
      </div>
      <div class="category-card">
        <a href="products.php?category=pins" class="category-link" aria-label="Pins & ID Lace">
          <img src="assets/images/pins.jpg" alt="Pins & ID Lace">
          <p>Pins & ID Lace</p>
        </a>
      </div>
      <div class="category-card">
        <a href="products.php?category=accessories" class="category-link" aria-label="Accessories">
          <img src="assets/images/accessories.jpg" alt="Accessories">
          <p>Accessories</p>
        </a>
      </div>
      <div class="category-card">
        <a href="products.php?category=essentials" class="category-link" aria-label="Student Essential">
          <img src="assets/images/student_essential.jpg" alt="Student Essential">
          <p>Student Essential</p>
        </a>
      </div>
    </div>
  </section>

  <!-- STUDENTS PICKS -->
  <section class="students-picks">
    <h3 class="section-title">STUDENTS PICKS</h3>
    <div class="picks-row">
      <div class="product-card">
        <a href="product.php?category=notebook" class="category-link" aria-label="Notebook">
          <img src="assets/images/notebook.jpg" alt="Notebook">
          <p>Notebook</p>
        </a>
      </div>
      <div class="product-card">
        <a href="product.php?category=id_lace" class="category-link" aria-label="Notebook">
          <img src="assets/images/id_lace.jpg" alt="ID Lace">
          <p>ID Lace</p>
        </a>
      </div>
      <div class="product-card">
        <a href="product.php?category=uniforvacuum_flask" class="category-link" aria-label="Notebook">
          <img src="assets/images/vacuum_flask.jpg" alt="Vacuum Flask">
          <p>Vacuum Flask</p>
        </a>
      </div>
      <div class="product-card">
        <a href="product.php?category=canvas_bag" class="category-link" aria-label="Notebook">
          <img src="assets/images/canvas_bag.jpg" alt="Canvas Bag">
          <p>Canvas Bag</p>
        </a>
      </div>
      <div class="product-card">
        <a href="product.php?category=customized_mug" class="category-link" aria-label="Notebook">
          <img src="assets/images/customized_mug.jpg" alt="Customized Mug">
          <p>Customized Mug</p>
        </a>
      </div>
      <div class="product-card">
        <a href="product.php?category=mini_fan" class="category-link" aria-label="Notebook">
          <img src="assets/images/mini_fan.jpg" alt="Mini Fan">
          <p>Mini Fan</p>
        </a>
      </div>
    </div>

    <div style="text-align:center;">
      <a href="products.php" class="view-more">View More</a>
    </div>
    </section>

    <!-- ABOUT (cream) -->
    <section class="about-cream">
    <div class="about-inner">
        
        <div class="about-text">
        <h3>ABOUT</h3>
        <p>
            CampusCart is your one-stop shop for affordable and reliable university essentials.
            From uniforms and PE wear to pins, accessories, and everyday student must-haves,
            we make shopping simple and convenient for every BatStateU student.
        </p>
        <p>
            Our goal is to provide quality products that support your academic journey and campus life—delivered
            with ease, affordability, and trust. We also aim to make every purchase hassle-free by ensuring
            accessibility and convenience, whether you’re preparing for classes, events, or day-to-day campus needs.
            With CampusCart, students can save time and focus more on academics while still having everything they
            need at their fingertips.
        </p>
        <p>
            At CampusCart, we believe that every student deserves access to essentials that fit their needs,
            so you can focus on what truly matters: learning, growth, and success.
        </p>
        </div>

        <div class="about-image">
        <img src="assets/images/rgo-logo.jpg" alt="Resource Generation Office - BatStateU">
        </div>
    </div>
    </section>
  
    <!-- CAMPUSCART INFO (white container) -->
    <section class="campuscart-white">
      <div class="cart-inner">
      
          <div class="cart-left">
          <img src="assets/images/BSU-logo.webp" alt="CampusCart Logo" class="cart-logo">
          <h4><span style="color:#C8102E;">CampusCart</span><span style="color:#111;">.com</span></h4>
          <p>
              Affordable essentials, right at your fingertips—making every BatStateU
              student’s campus journey easier, smarter, and more convenient.
          </p>
          <div class="cart-social">
              <a href="#"><i class="bi bi-facebook"></i></a>
              <a href="#"><i class="bi bi-instagram"></i></a>
              <a href="#"><i class="bi bi-envelope-fill"></i></a>
          </div>
          </div>

          <!-- MIDDLE: RESOURCES -->
          <div class="cart-column">
          <h5>Resources</h5>
          <ul>
              <li><a href="#">Campus Announcements</a></li>
              <li><a href="#">Student Handbook</a></li>
              <li><a href="#">Events & Activities</a></li>
              <li><a href="#">Academic Calendar</a></li>
          </ul>
          </div>

          <!-- MIDDLE: USEFUL INFO -->
          <div class="cart-column">
          <h5>Useful Info</h5>
          <ul>
              <li><a href="#">Privacy Policy</a></li>
              <li><a href="#">FAQs</a></li>
              <li><a href="#">Terms & Conditions</a></li>
              <li><a href="#">Frequently Asked Questions</a></li>
          </ul>
          </div>

          <!-- RIGHT: CONTACT -->
          <div class="cart-column">
          <h5>Contact Us</h5>
          <p>
              We’d love to hear from you! For questions, product inquiries, or
              assistance with your orders, feel free to reach out:
          </p>
          <p><strong>Address:</strong> Brgy. Maraouy, Lipa City, Batangas</p>
          <p><strong>Phone:</strong> (043) 123-4567</p>
          <p><strong>Email:</strong> campuscart@batstate-u.edu.ph</p>
          </div>
      </div>
    </section>

</main>

    <!-- FOOTER -->
    <footer class="footer text-white mt-auto d-flex justify-content-center align-items-center">
        <p class="mb-0">&copy; 2025 BSU Cart. All rights reserved.</p>
    </footer>
    <!-- Bootstrap CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>



    
</body>
</html>
