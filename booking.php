<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "sagarlawns";

// Connect to DB
$conn = new mysqli($host, $user, $password, $database , 3308);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form data safely
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$event_type = $_POST['event_type'] ?? '';
$guest_count = $_POST['guest_count'] ?? '';
$decoration = $_POST['decoration'] ?? '';
$food = $_POST['food'] ?? '';
$checkin = $_POST['checkin'] ?? '';
$checkout = $_POST['checkout'] ?? '';

// Insert data
$sql = "INSERT INTO bookings (name, email, phone, event_type, guest_count, decoration, food, checkin, checkout)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssss", $name, $email, $phone, $event_type, $guest_count, $decoration, $food, $checkin, $checkout);

if ($stmt->execute()) {
  header("Location: paymentPage.html");
  exit();
  } else {
    echo "<p style='color: red;'>❌ Error: " . $stmt->error . "</p>";
  }
  

$stmt->close();
$conn->close();
?>
