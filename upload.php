<?php
// Folder to store uploads
$targetDir = "uploads/";

// Create folder if it doesn't exist
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
}

// Get uploaded file
$receipt = $_FILES["receipt"];

// Generate unique filename to prevent overwrite
$filename = uniqid("receipt_", true) . "_" . basename($receipt["name"]);
$targetFile = $targetDir . $filename;

// Move uploaded file to target directory
if (move_uploaded_file($receipt["tmp_name"], $targetFile)) {
    
    // Connect to DB
    $conn = new mysqli("localhost", "root", "", "sagarlawns" , 3308);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Sanitize inputs
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $receipt_path = $conn->real_escape_string($targetFile);
    $amount = 1000.00; // Set amount to ₹1

    // Insert into DB with ₹1
    $sql = "INSERT INTO payments (name, email, receipt_path, amount) 
            VALUES ('$name', '$email', '$receipt_path', $amount)";
    
    if ($conn->query($sql) === TRUE) {
        $conn->close();
        // Redirect with success
        header("Location: paymentPage.html?uploaded=true");
        exit();
    } else {
        echo "Error: " . $conn->error;
        $conn->close();
    }
} else {
    echo "Sorry, there was an error uploading your file.";
}
?>
