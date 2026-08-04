<?php
require_once "../includes/autoload.php";
header("Content-Type: application/json");
try {
    $id = $_GET["id"] ?? 0;
    $database = new Database();
    $connection = $database->connect();
    $product = new Product($connection);
    $data = $product->getProductById($id);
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