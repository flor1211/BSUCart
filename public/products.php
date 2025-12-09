<?php

    session_start();
    include "includes/session.php";
    

    require_once __DIR__ . '/../controllers/CategoryController.php';
    require_once __DIR__ . '/../controllers/ProductController.php';
    require_once __DIR__ . '/../config/helpers.php';

    $categoryController = new CategoryController();
    $category = $categoryController->fetchCategorieswithImage();

    // echo "<pre>";
    // print_r($_SESSION);
    // echo"</pre>";


    $productController = new ProductController();
    $products = $productController->fetchProductperCategory();


    // Group products by category
    $productsByCategory = [];
    foreach($products['data'] as $prod) {
        $productsByCategory[$prod['category_name']][] = $prod;
    }

    // echo "<pre>";
    // print_r($products);
    // echo"</pre>";
    // exit();
    
?>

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
        main {
            margin: 0 30px;
        }

        h2 {
            margin: 20px 0;
        }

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
        .category.active {
            border: 2px solid #b30000;
        }

        @media (max-width: 768px) {
            .categories {
                flex-wrap: nowrap;
                overflow-x: auto;
                justify-content: flex-start;
                padding: 0 20px 8px;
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
            height: 100%;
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

            main {
                margin: 0 10px;
            }

            .product-card h4 {
                font-size: 15px;
            }
            .product-card p {
                font-size: 15px;
            }
            .btn {
                font-size: 13px;
                padding: 5px 12px;
            }

        }
        @media (max-width: 768px) {
            .products {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                gap: 16px;
            }
            .product-card h4 {
                font-size: 14px;
            }
            .product-card p {
                font-size: 14px;
            }
            .btn {
                font-size: 12px; padding: 4px 10px;
            }
        }
        @media (max-width: 480px) {
            .products {
                grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
                gap: 12px;
            }
            .product-card {
                padding: 8px;
            }
            .product-card h4 {
                font-size: 13px;
            }
            .product-card p {
                font-size: 13px;
            }
            .btn { 
                font-size: 11px;
                padding: 3px 8px;
            }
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
            <?php foreach($category['data'] as $cat): ?>
                <div class="category" data-category="<?= $cat['category_name'] ?>">
                    <img src="<?= image($cat['category_image']) ?>" alt="<?= $cat['category_name'] ?>">
                    <p><?= $cat['category_name'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>


        <!-- Products per category -->
        <div>
            <?php foreach ($category['data'] as $cat): ?>
                <?php $catName = $cat['category_name']; ?>
                <div class="category-block">
                    <h3><?= htmlspecialchars($catName) ?></h3>
                    <div class="products">
                        <?php if (!empty($productsByCategory[$catName])): ?>
                            <?php foreach ($productsByCategory[$catName] as $prod): ?>
                                <?php if (!empty($prod['product_id'])): ?>
                                    <div class="product-card" onclick="window.location.href='product.php?id=<?= $prod['product_id'] ?>'">
                                        <img src="<?= image($prod['image']) ?>" alt="<?= htmlspecialchars($prod['product_name']) ?>">
                                        <h4><?= htmlspecialchars($prod['product_name']) ?></h4>
                                        <div class="price-row">
                                            <p>₱<?= htmlspecialchars($prod['price']) ?></p>
                                            <?php if ($prod['stock'] == 0): ?>
                                            <div class="buttons">
                                                <span>Out of Stock</span>
                                            </div>
                                            <?php else : ?>
                                            <div class="buttons">
                                                <button class="btn btn-buy">Buy</button>
                                                <button class="btn btn-cart"><i class="bi bi-cart-plus"></i></button>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <p style="color: #b30000; font-style: italic;">No Available Products</p>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p style="color: #b30000; font-style: italic;">No Available Products</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>


        
    </main>

    <!-- Botton Navbar -->
    <?php include "includes/botnavbar.php" ?>

    <!-- FOOTER -->
    <footer class="footer text-white mt-auto d-flex justify-content-center align-items-center">
        <p class="mb-0">&copy; 2025 BSU Cart. All rights reserved.</p>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const categories = document.querySelectorAll(".category");
            const categoryBlocks = document.querySelectorAll(".category-block");

            categories.forEach(cat => {
                cat.addEventListener("click", () => {
                    // Remove active class from all
                    categories.forEach(c => c.classList.remove("active"));
                    cat.classList.add("active");

                    const selected = cat.dataset.category;

                    // Move the selected category block to the top of the products container
                    categoryBlocks.forEach(block => {
                        if(block.querySelector("h3").textContent === selected){
                            block.parentNode.prepend(block);
                        }
                    });
                });
            });

            categories[0].classList.add("active");
        });
    </script>


    <script>
        

        // document.addEventListener("click", function(e) {
        // // Buy button
        // if (e.target.closest(".btn-buy")) {
        //     e.stopPropagation();
        //     window.location.href = "checkout.php";
        // }

        // // Cart button
        // if (e.target.closest(".btn-cart")) {
        //     e.stopPropagation();  
        //     window.location.href = "cart.php";
        // }
        // });


    </script>

    <!-- Bootstrap CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>
</html>