<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSU Cart | Product Listing</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

     <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/pages.css">

    <style> 
      main { margin: 0 30px; }

      h2 { margin: 20px 0; }

      /* Categories row */
      .categories {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-bottom: 10px;
        flex-wrap: wrap;
      }

      .category {
        width: 120px;
        height: 150px;
        cursor: pointer;
        border: 2px solid transparent;
        border-radius: 8px;
        transition: 0.3s;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        flex-shrink: 0;
      }
      .category img {
        width: 100%;
        height: 100px;
        object-fit: cover;
        border-radius: 8px;
      }
      .category p {
        margin: 5px 0 0;
        font-size: 14px;
        text-align: center;
        line-height: 1.2;
        min-height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      .category.active { border: 2px solid #b30000; }

      @media (max-width: 768px) {
        .categories {
          flex-wrap: nowrap;
          overflow-x: auto;
          justify-content: flex-start;   /* back to flex-start for proper scroll */
          padding: 0 20px 8px;           /* 🔹 add horizontal padding so first/last items aren’t cut */
          -webkit-overflow-scrolling: touch;
        }
        .categories::-webkit-scrollbar { height: 4px; }
        .categories::-webkit-scrollbar-thumb {
          background: #b30000;
          border-radius: 6px;
        }
        .categories::-webkit-scrollbar-track {
          background: rgba(0,0,0,0.03);
          border-radius: 6px;
        }
      }

      /* Category block separator */
      .category-block {
        margin: 30px 20px;
        text-align: left;
      }
      .category-block h3 {
        margin-bottom: 15px;
        font-size: 20px;
        border-bottom: 2px solid #b30000;
        display: inline-block;
        padding-bottom: 5px;
      }

      /* Products grid (wraps, no scroll) */
      .products {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
        margin-top: 5px;
        padding-bottom: 10px;
      }

      /* Product card */
      .product-card {
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 10px;
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background: #f8f9fa;
        display: flex;
        flex-direction: column;
        cursor: pointer;
      }
      .product-card:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 18px rgba(0,0,0,0.15);
      }

      .product-card a img {
        width: 100%;
        border-radius: 10px;
        transition: transform 0.3s ease;
        height: auto;
        display: block;
      }

      .product-card h4 {
        margin: 8px 0 2px;
        font-size: 16px;
        text-align: left;
        width: 100%;
      }

      /* Price + buttons row */
      .price-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-top: 6px;
        flex-wrap: wrap;
      }

      .product-card p {
        margin: 0;
        font-weight: bold;
        color: #b30000;
        text-align: left;
        flex-shrink: 0;
      }

      .product-card .buttons {
        display: flex;
        flex-direction: row;
        gap: 6px;
      }

      .btn {
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
        transition: 0.3s ease, transform 0.2s ease;
      }
      .btn:hover {
        transform: scale(1.05); 
      }

      .btn-buy {
        padding: 6px 16px;
        background: #b30000;
        color: #fff;
        order: 1;
      }

      .btn-buy:hover { 
        background:rgb(255, 255, 255); 
        color: #b10000;
        border: 1px solid #b30000;
      }

      .btn-cart {
        padding: 6px 10px;
        background: #fff;
        color: #b10000;
        border: 1px solid #ddd;
        order: 2;
      }
      .btn-cart:hover { 
        background: #b10000;
        color: white;
      }

      /* Responsive scaling */
      @media (max-width: 992px) {

        main { margin: 0 10px; }

        .product-card h4 { font-size: 15px; }
        .product-card p { font-size: 15px; }
        .btn { font-size: 13px; padding: 5px 12px; }

      }
      @media (max-width: 768px) {
        .products {
          grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
          gap: 16px;
        }
        .product-card h4 { font-size: 14px; }
        .product-card p { font-size: 14px; }
        .btn { font-size: 12px; padding: 4px 10px; }
      }
      @media (max-width: 480px) {
        .products {
          grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
          gap: 12px;
        }
        .product-card { padding: 8px; }
        .product-card h4 { font-size: 13px; }
        .product-card p { font-size: 13px; }
        .btn { font-size: 11px; padding: 3px 8px; }
      }

      /* Featured product card */
      .product-featured {
        display: flex;
        flex-direction: row;
        align-items: stretch;
        border-radius: 15px;
        background: linear-gradient(135deg, #b30000, #7a0000);
        color: #fff;
        padding: 15px;
        min-width: 400px;
        max-width: 600px;
        margin: 0 auto 20px;
      }
      .product-featured img {
        width: 150px;
        height: auto;
        object-fit: contain;
        border-radius: 8px;
        margin-right: 15px;
        background: #fff;
      }
      .product-featured .details {
        flex: 1;
        background: #fff;
        color: #000;
        border-radius: 10px;
        padding: 10px;
      }
      .product-featured .details h4 { margin: 5px 0; color: #b30000; }
      .product-featured table { width: 100%; font-size: 14px; margin: 10px 0; }
      .product-featured table td { padding: 3px 6px; border-bottom: 1px solid #ddd; }
      .product-featured .buttons { margin-top: 10px; display: flex; gap: 10px; }
      @media (max-width: 576px) {
        .product-featured { flex-direction: column; text-align: center; }
        .product-featured img { margin: 0 auto 10px; }
      }
    </style>

</head>
<body>
  <!-- NAVBAR -->
  <?php include "includes/topnavbar.php" ?>
   
  <main>

    <h2 style="text-align: center;" ><strong>AFFORDABLE STUDENT ESSENTIALS,<br>RIGHT AT YOUR FINGERTIPS</strong></h2>

    <!-- Category thumbnails -->
    <div class="categories">
      <div class="category active" data-category="uniform">
        <img src="assets/images/uniform.jpg" alt="Uniforms & Textile">
        <p>Uniforms & Textile</p>
      </div>
      <div class="category" data-category="pins">
        <img src="assets/images/pins.jpg" alt="Pins & Lace">
        <p>Pins & ID Lace</p>
      </div>
      <div class="category" data-category="accessories">
        <img src="assets/images/accessories.jpg" alt="Accessories">
        <p>Accessories</p>
      </div>
      <div class="category" data-category="essentials">
        <img src="assets/images/student_essential.jpg" alt="Student Essential">
        <p>Student Essential</p>
      </div>
    </div>

    <!-- Product container -->
    <div id="category-container"></div>

  </main>

  <!-- Botton Navbar -->
  <?php include "includes/botnavbar.php" ?>

  <!-- FOOTER -->
  <footer class="footer text-white mt-auto d-flex justify-content-center align-items-center">
      <p class="mb-0">&copy; 2025 BSU Cart. All rights reserved.</p>
  </footer>

  <script>
    const products = {
      uniform: [
        { name: "College Blouse", price: "Php 315.00", img: "assets/images/CollegeBlouse.jpg" },
        { name: "College Skirt", price: "Php 315.00", img: "assets/images/CollegeSkirt.jpg" },
        { name: "College Barong", price: "Php 350.00", img: "assets/images/barong.jpg" },
        { name: "College Pants", price: "Php 315.00", img: "assets/images/pants.jpg" },
        { name: "Extra Uniform", price: "Php 400.00", img: "assets/images/uniform.jpg" },
        { name: "Extra Uniform", price: "Php 400.00", img: "assets/images/uniform.jpg" },
        { name: "Extra Uniform", price: "Php 400.00", img: "assets/images/uniform.jpg" }
      ],
      accessories: [
        { name: "Lace Ballpen", price: "Php 315.00", img: "assets/images/CollegeBlouse.jpg" },
        { name: "Bag Charm", price: "Php 150.00", img: "assets/images/CollegeBlouse.jpg" },
        { name: "College Cap", price: "Php 250.00", img: "assets/images/CollegeBlouse.jpg" },
        { name: "Wristband", price: "Php 80.00", img: "assets/images/CollegeBlouse.jpg" }
      ],
      essentials: [
        { name: "Wooden Ballpen", price: "Php 315.00", img: "assets/images/CollegeBlouse.jpg" },
        { name: "Faux Notebook", price: "Php 330.00", img: "assets/images/CollegeBlouse.jpg" },
        { name: "Sticky Notes", price: "Php 120.00", img: "assets/images/CollegeBlouse.jpg" },
        { name: "Highlighter Set", price: "Php 220.00", img: "assets/images/CollegeBlouse.jpg" }
      ],
      pins: [
        { name: "College Pins", price: "Php 315.00", img: "assets/images/CollegeBlouse.jpg" },
        { name: "College ID Lace", price: "Php 55.00", img: "assets/images/CollegeBlouse.jpg" },
        { name: "Custom Badge", price: "Php 100.00", img: "assets/images/CollegeBlouse.jpg" },
        { name: "BSU Crest Pin", price: "Php 150.00", img: "assets/images/CollegeBlouse.jpg" },
        { name: "Honor Pin", price: "Php 180.00", img: "assets/images/CollegeBlouse.jpg" }
      ]
    };

    const categories = document.querySelectorAll(".category");
    const container = document.getElementById("category-container");

    function renderCategories(firstCategory) {
      container.innerHTML = "";
      const order = [firstCategory, ...Object.keys(products).filter(c => c !== firstCategory)];

      order.forEach(cat => {
        const block = document.createElement("div");
        block.classList.add("category-block");
        block.innerHTML = `<h3>${getCategoryName(cat)}</h3><div class="products"></div>`;
        
        const productGrid = block.querySelector(".products");

        products[cat].forEach(p => {
          productGrid.innerHTML += `
            <div class="product-card" onclick="window.location.href='product.php?name=${encodeURIComponent(p.name)}'">
              <img src="${p.img}" alt="${p.name}">
              <h4>${p.name}</h4>
              <div class="price-row">
                <p>${p.price}</p>
                <div class="buttons">
                  <button class="btn btn-buy">Buy</button>
                  <button class="btn btn-cart"><i class="bi bi-cart-plus"></i></button>
                </div>
              </div>
            </div>
          `;
        });


        container.appendChild(block);
      });
    }

    function getCategoryName(key) {
      switch (key) {
        case "uniform": return "Uniform & Textile";
        case "pins": return "Pins & ID Lace";
        case "accessories": return "Accessories";
        case "essentials": return "Student Essential";
      }
    }

        // ✅ Basahin category mula sa URL
        const urlParams = new URLSearchParams(window.location.search);
        const selectedCategory = urlParams.get("category") || "uniform";

        // Render default or selected
        renderCategories(selectedCategory);

        // I-highlight active category
        categories.forEach(cat => {
          if (cat.dataset.category === selectedCategory) {
            cat.classList.add("active");
          } else {
            cat.classList.remove("active");
          }
        });


    // Category click
    categories.forEach(cat => {
      cat.addEventListener("click", () => {
        categories.forEach(c => c.classList.remove("active"));
        cat.classList.add("active");
        renderCategories(cat.dataset.category);
      });
    });

    document.addEventListener("click", function(e) {
      // Buy button
      if (e.target.closest(".btn-buy")) {
        e.stopPropagation();
        window.location.href = "checkout.php";
      }

      // Cart button
      if (e.target.closest(".btn-cart")) {
        e.stopPropagation();  
        window.location.href = "cart.php";
      }
    });


  </script>

  <!-- Bootstrap CDN -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>
</html>