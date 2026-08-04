<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Listing</title>
    <link rel="stylesheet" href="./assets/css/style.css?v=<?php echo filemtime('./assets/css/style.css'); ?>">
    <link rel="stylesheet" href="./assets/css/plp.css?v=<?php echo filemtime('./assets/css/plp.css'); ?>">
    <link rel="stylesheet" href="./assets/css/login.css?v=<?php echo filemtime('./assets/css/login.css'); ?>">
    <link rel="stylesheet" href="./assets/css/footer1.css?v=<?php echo filemtime('./assets/css/footer1.css'); ?>">
    <link rel="stylesheet" href="./assets/css/footer2.css?v=<?php echo filemtime('./assets/css/footer2.css'); ?>">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>
    <?php include("./pages/header.php") ?>
    <?php include "login.php"; ?>
    <main>
        <div class="main_container">
            <div class="main_content">
                <div class="filter_button">
                    <button id="openFilter">
                        <i class="fa-solid fa-sliders"></i>
                        FILTER
                    </button>
                </div>
                <div class="collection_header">
                    <h1>END OF SEASON SALE</h1>
                </div>
                <div class="sort_button">
                    <button id="openSort">
                        SORT BY: Featured
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                </div>
            </div>
            <p id="productCount" class="filter_count">
                Showing 0 Products
            </p>
        </div>
    </main>

    <!-- Overlay -->

    <div id="overlay_filter" class="overlay_filter"></div>

    <!-- Filter Sidebar -->

    <div id="filterSidebar" class="filter_sidebar">
        <div class="sidebar_header">
            <h2>
                FILTERS
            </h2>
            <button id="closeFilter">
                ✕
            </button>
        </div>
        <div class="filter_section">
            <button class="filter_heading">
                <span>Price</span>
                <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="filter_body">
                <label>
                    <input type="radio" name="price" value="0-1000">
                    ₹0 - ₹1000
                </label>
                <label>
                    <input type="radio" name="price" value="1000-3000">
                    ₹1000 - ₹3000
                </label>
                <label>
                    <input type="radio" name="price" value="3000-5000">
                    ₹3000 - ₹5000
                </label>
                <label>
                    <input type="radio" name="price" value="5000+">
                    ₹5000+
                </label>
            </div>
        </div>
        <hr>
        <div class="filter_section">
            <button class="filter_heading">
                <span>Brand</span>
                <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="filter_body">
                <label>
                    <input type="checkbox" value="Levis" class="brandFilter">
                    Levi's
                </label>
                <label>
                    <input type="checkbox" value="Nike" class="brandFilter">
                    Nike
                </label>
                <label>
                    <input type="checkbox" value="Puma" class="brandFilter">
                    Puma
                </label>
            </div>
        </div>
        <hr>
        <div class="filter_section">
            <button class="filter_heading">
                <span>Discount</span>
                <i class="fa-solid fa-chevron-down"></i>
            </button>
            <div class="filter_body">
                <label>
                    <input type="radio" name="discount" value="10">
                    10% & Above
                </label>
                <label>
                    <input type="radio" name="discount" value="20">
                    20% & Above
                </label>
                <label>
                    <input type="radio" name="discount" value="30">
                    30% & Above
                </label>
            </div>
        </div>
        <button id="applyFilter" class="apply_btn">
            APPLY FILTER
        </button>
    </div>

    <!-- Sort Popup -->

    <div id="sortPopup" class="sort_popup">
        <h3>
            SORT BY
        </h3>
        <label>
            <input type="radio" name="sort" value="featured" checked>
            Featured
        </label>
        <label>
            <input type="radio" name="sort" value="latest">
            Latest
        </label>
        <label>
            <input type="radio" name="sort" value="az">
            Alphabetically A-Z
        </label>
        <label>
            <input type="radio" name="sort" value="za">
            Alphabetically Z-A
        </label>
        <label>
            <input type="radio" name="sort" value="price_low">
            Price Low → High
        </label>
        <label>
            <input type="radio" name="sort" value="price_high">
            Price High → Low
        </label>
    </div>
    <div class="plp_container">
        <div id="productGrid" class="product_grid">
        </div>
    </div>
    <?php include "pages/footer1.php"; ?>
    <?php include "pages/footer2.php"; ?>

    <script src="./assets/js/plp.js?v=<?php echo filemtime('./assets/js/plp.js'); ?>"></script>
    <script src="./assets/js/script.js?v=<?php echo filemtime('./assets/js/script.js'); ?>"></script>
    <script src="./assets/js/menu.js?v=<?php echo filemtime('./assets/js/menu.js'); ?>"></script>
    <script src="./assets/js/auth.js?v=<?php echo filemtime('./assets/js/auth.js'); ?>"></script>
</body>

</html>