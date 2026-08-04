<?php

require_once "../includes/autoload.php";
header("Content-Type: application/json");
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(
        Response::error(
            "invalid_request",
            "Invalid request method."
        )
    );
    exit;
}
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = trim($_POST["password"] ?? "");
$db = new Database();
$conn = $db->connect();
$user = new User($conn);
$response = $user->register(
    $name,
    $email,
    $password
);
echo json_encode($response);