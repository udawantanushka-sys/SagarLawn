<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "root";
$password = "";
$dbname = "sagarlawns";

$conn = new mysqli($host, $user, $password, $dbname , 3308);

if ($conn->connect_error) {
  http_response_code(500);
  echo json_encode(["error" => "Database connection failed"]);
  exit;
}

$sql = "SELECT name, phone, enquiry, message, created_at FROM contacts ORDER BY created_at DESC";
$result = $conn->query($sql);

$feedbacks = [];

if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $feedbacks[] = $row;
  }
}

header('Content-Type: application/json');
echo json_encode($feedbacks);
$conn->close();
?>
