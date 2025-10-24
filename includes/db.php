<?php
$servername = "localhost";
$username = "root";     // or your DB username
$password = "";         // or your DB password
$database = "inventory_db";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
