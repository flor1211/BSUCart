<?php
  session_start();
  
  unset($_SESSION['google_signUp']);
  
  echo "<pre>";
  print_r ($_SESSION);
  echo "</pre>";



?>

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
  <?php include "includes/topnavbar.php" ?>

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

    <!-- Botton Navbar -->
    <?php include "includes/botnavbar.php" ?>
      
  </main>

    <!-- FOOTER -->
    <footer class="footer text-white mt-auto d-flex justify-content-center align-items-center">
        <p class="mb-0">&copy; 2025 BSU Cart. All rights reserved.</p>
    </footer>

    <!-- Bootstrap CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>



    
</body>
</html>
