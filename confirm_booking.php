<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sagarlawns";

$conn = new mysqli($servername, $username, $password, $dbname , 3308);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $sql = "UPDATE bookings SET status='Confirmed' WHERE id=$id";
  if ($conn->query($sql) === TRUE) {
    echo "success";
  } else {
    echo "error";
  }
} else {
  echo "invalid";
}

$conn->close();
?>