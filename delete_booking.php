<?php
// Enable error reporting for debugging (optional)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Connect to the database
$conn = new mysqli("localhost", "root", "", "sagarlawns" , 3308);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if 'id' is set in URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Secure conversion

    // Prepare and execute delete query
    $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // Redirect back to dashboard or bookings page
        header("Location: admin-dashboard.html");
        exit();
    } else {
        echo "Error deleting booking: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "No booking ID provided.";
}

$conn->close();
?>
