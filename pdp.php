<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Product Details</title>

    <link rel="stylesheet" href="./assets/css/style.css?v=<?php echo filemtime('./assets/css/style.css'); ?>">
    <link rel="stylesheet" href="./assets/css/pdp.css?v=<?php echo filemtime('./assets/css/pdp.css'); ?>">
    <link rel="stylesheet" href="./assets/css/login.css?v=<?php echo filemtime('./assets/css/login.css'); ?>">
    <link rel="stylesheet" href="./assets/css/footer1.css?v=<?php echo filemtime('./assets/css/footer1.css'); ?>">
    <link rel="stylesheet" href="./assets/css/footer2.css?v=<?php echo filemtime('./assets/css/footer2.css'); ?>">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
<?php include "pages/header.php"; ?>
<?php include "login.php"; ?>
<div class="pdp_container">
    <!-- LEFT SIDE -->
    <div class="gallery">
        <!-- Thumbnail Images -->
        <div
            id="thumbnailContainer"
            class="thumbnail_container">
        </div>
        <!-- Main Image -->
        <div class="main_image">
            <img
                id="mainImage"
                src="./uploads/products/shirt1.jpg"
                alt="">
        </div>
    </div>
    <!-- RIGHT SIDE -->
    <div
        id="productInfo"
        class="product_details">
    </div>
</div>
<?php include "pages/footer1.php"; ?>
<?php include "pages/footer2.php"; ?>

<script src="./assets/js/pdp.js?v=<?php echo filemtime('./assets/js/pdp.js'); ?>"></script>
<script src="./assets/js/script.js?v=<?php echo filemtime('./assets/js/script.js'); ?>"></script>
<script src="./assets/js/menu.js?v=<?php echo filemtime('./assets/js/menu.js'); ?>"></script>
<script src="./assets/js/auth.js?v=<?php echo filemtime('./assets/js/auth.js'); ?>"></script>
</body>
</html>