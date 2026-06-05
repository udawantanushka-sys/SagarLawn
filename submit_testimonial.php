<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "sagarlawns";

// Create DB connection
$conn = new mysqli($host, $user, $pass, $dbname , 3308);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get and sanitize form input
$name = $conn->real_escape_string($_POST['name']);
$message = $conn->real_escape_string($_POST['message']);
$rating = intval($_POST['ratingValue']);

// Insert into testimonials table
$sql = "INSERT INTO testimonials (name, message, rating) VALUES ('$name', '$message', '$rating')";

if ($conn->query($sql)) {
  echo "<script>alert('Thank you! Your testimonial has been submitted.'); window.location.href='view.html';</script>";
} else {
  echo "Error: " . $conn->error;
}

$conn->close();
?>
