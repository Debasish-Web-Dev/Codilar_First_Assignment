<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Levi's Men's Collection - Shop the Latest Styles
        - Levis India Store</title>
    <!-- <link rel="stylesheet" href="./assets/css/style.css"> -->
    <link rel="stylesheet" href="./assets/css/style.css?v=<?php echo filemtime('./assets/css/style.css'); ?>">
    <link rel="stylesheet" href="./assets/css/login.css?v=<?php echo filemtime('./assets/css/login.css'); ?>">
    <link rel="stylesheet" href="./assets/css/footer1.css?v=<?php echo filemtime('./assets/css/footer1.css'); ?>">
    <link rel="stylesheet" href="./assets/css/footer2.css?v=<?php echo filemtime('./assets/css/footer2.css'); ?>">
    <link rel="stylesheet" href="./assets/css/product.css?v=<?php echo filemtime('./assets/css/product.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    <!-- header part -->
    <?php include("./pages/header.php") ?>
    <?php include "login.php"; ?>
    <!-- main part -->
    <?php include("./pages/main.php") ?>
    <!-- Footer part -->
    <?php include("./pages/footer1.php") ?>
    <?php include("./pages/footer2.php") ?>
    <!-- <script src="./assets/js/login.js"></script> -->
    <script src="./assets/js/script.js?v=<?php echo filemtime('./assets/js/script.js'); ?>"></script>
    <script src="./assets/js/menu.js?v=<?php echo filemtime('./assets/js/menu.js'); ?>"></script>
    <script src="./assets/js/auth.js?v=<?php echo filemtime('./assets/js/auth.js'); ?>"></script>

</body>
</html>