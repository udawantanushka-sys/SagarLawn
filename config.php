<?php
// config.php - Database connection

$servername = "localhost";
$username = "root";
$password = ""; // default for XAMPP
$database = "sagarlawns";

// Create connection
$conn = new mysqli($servername, $username, $password, $database , 3308);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
