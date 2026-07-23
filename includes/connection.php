<?php

$host="localhost";

$user="root";

$password="";

$database="levis_clone";

$conn=mysqli_connect($host,$user,$password,$database);

if(!$conn){

    die("Database Connection Failed");

}

?>