<?php

session_start();

include("../includes/connection.php");

if($_SERVER["REQUEST_METHOD"]=="POST")
{

    $email=trim($_POST["email"]);
    $password=trim($_POST["password"]);

    $stmt=$conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();

    $result=$stmt->get_result();

    if($result->num_rows > 0)
    {

        $user=$result->fetch_assoc();

        if(password_verify($password,$user["password"]))
        {

            $_SESSION["user_id"]=$user["id"];
            $_SESSION["user_name"]=$user["name"];
            $_SESSION["user_email"]=$user["email"];

            echo json_encode([
                "status"=>"success",
                "name"=>$user["name"],
                "email"=>$user["email"]
            ]);

        }
        else
        {

            echo json_encode([
                "status"=>"wrong_password"
            ]);

        }

    }
    else
    {

        echo json_encode([
            "status"=>"not_found"
        ]);

    }

}
?>