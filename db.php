<?php
$host = "localhost";
$user = "root";   // Change if needed
$pass = "";       // Change if you set a password
$db   = "ecommerce-fexty";
// $db = "phpmyadmin";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8");
?>
