<?php
require_once "../includes/autoload.php";
header("Content-Type: application/json");
try {
    $database = new Database();
    $connection = $database->connect();
    $category = new Category($connection);
    $categories = $category->getAllCategories();
    echo json_encode(
        [
            "status" => "success",
            "data" => $categories
        ]
    );
} catch (Exception $e) {
    echo json_encode(
        [
            "status" => "error",
            "message" => $e->getMessage()
        ]
    );
}