<?php

//start the session

session_start();

//remove the session variable

session_unset();

//completely destroy the session on the server

session_destroy();

header("Location:index.php");

exit();

?>