<?php

session_start();

include("../includes/connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {

        echo json_encode([
            "status" => "exists",
            "message" => "Email already exists."
        ]);

        exit();
    }

    // Hash Password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert User
    $insert = $conn->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");

    $insert->bind_param(
        "sss",
        $name,
        $email,
        $hashedPassword
    );

    if ($insert->execute()) {

        echo json_encode([
            "status" => "success",
            "message" => "Registration Successful"
        ]);

    } else {

        echo json_encode([
            "status" => "error",
            "message" => "Something went wrong."
        ]);

    }

}
?>