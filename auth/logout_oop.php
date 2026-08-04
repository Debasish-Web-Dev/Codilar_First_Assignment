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
$db = new Database();
$conn = $db->connect();
$user = new User($conn);
$response = $user->logout();
echo json_encode($response);