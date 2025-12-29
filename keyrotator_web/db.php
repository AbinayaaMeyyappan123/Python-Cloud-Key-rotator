<?php
// Database connection
$host = "localhost";
$user = "root";
$pass = "";  // default XAMPP password is empty
$dbname = "key_rotator";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
