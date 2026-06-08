<?php
$host="localhost";
$user="root";
$pass="";
$database="ujian_ecomerce";

$valid = mysqli_connect($host, $user, $pass, $database);

if ($valid->connect_error) {
    die("connection failed: " . $valid->connect_error);
}


?>