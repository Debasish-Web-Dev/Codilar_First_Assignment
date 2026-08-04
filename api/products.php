<?php
require_once "../includes/autoload.php";
header("Content-Type: application/json");
try {
    $subcategory = $_GET["subcategory"] ?? "";
    $database = new Database();
    $connection = $database->connect();
    $product = new Product($connection);
    // $data = $product->getProductsBySubcategory($subcategory);
    $search = $_GET["search"] ?? "";
    $data = $product->getProducts(
        $subcategory,
        $search
    );
    echo json_encode(
        [
            "status" => "success",
            "data" => $data
        ]
    );
}
catch(Exception $e){
    echo json_encode(
        [
            "status"=>"error",
            "message"=>$e->getMessage()
        ]
    );
}