<?php
require_once "../../includes/autoload.php";
$db = new Database();
$conn = $db->connect();
$product = new Product($conn);
$id = $_POST["id"];
$subcategory = $_POST["subcategory"];
$title = trim($_POST["title"]);
$slug = trim($_POST["slug"]);
$description = trim($_POST["description"]);
$brand = trim($_POST["brand"]);
$price = $_POST["price"];
$discount = $_POST["discount"];
$image = $_POST["old_image"];
if(!empty($_FILES["thumbnail"]["name"])){
    $image = $_FILES["thumbnail"]["name"];
    move_uploaded_file(
        $_FILES["thumbnail"]["tmp_name"],
        "../../uploads/products/".$image
    );
}
$product->updateProduct(
    $id,
    $subcategory,
    $title,
    $slug,
    $description,
    $brand,
    $price,
    $discount,
    $image
);
header("Location:index.php");
exit;