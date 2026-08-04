<?php
require_once "../../includes/autoload.php";
$database = new Database();
$conn = $database->connect();
$product = new Product($conn);
$subcategory = $_POST["subcategory"];
$title = trim($_POST["title"]);
$slug = trim($_POST["slug"]);
$description = trim($_POST["description"]);
$brand = trim($_POST["brand"]);
$price = $_POST["price"];
$discount = $_POST["discount"];
$image = $_FILES["thumbnail"]["name"];
$temp = $_FILES["thumbnail"]["tmp_name"];
move_uploaded_file(
    $temp,
    "../../uploads/products/".$image
);
$product->addProduct(
    $subcategory,
    $title,
    $slug,
    $description,
    $brand,
    $price,
    $discount,
    $image
);
header(
    "Location:index.php"
);
exit;