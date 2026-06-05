<?php
$conn = new mysqli("localhost", "root", "", "sagarlawns" , 3308);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT name, message, rating, created_at FROM testimonials ORDER BY id DESC";
$result = $conn->query($sql);

$testimonials = [];

if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $testimonials[] = $row;
  }
}

$conn->close();

header('Content-Type: application/json');
echo json_encode($testimonials);
?>
