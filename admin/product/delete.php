<?php
require_once "../../includes/autoload.php";
$database = new Database();
$connection = $database->connect();
$product = new Product($connection);
$id = $_GET["id"] ?? 0;
if($id){
    $product->deleteProduct($id);
}
header("Location:index.php");
exit;