<?php
session_start();

// Database credentials
$host = "localhost";
$db = "sagarlawns";
$user = "root";
$pass = "";

// Connect to MySQL
$conn = new mysqli($host, $user, $pass, $db , 3308);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle login POST request
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Prepare and bind
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    // Get result
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            
            // Optional: store user id or role if needed
            // $_SESSION['user_id'] = $user['id'];

            header("Location: home.html");
            exit();
        }
    }

    // If we reach here, login failed
    header("Location: index.html?error=invalid");
    exit();
}

$conn->close();
?>
