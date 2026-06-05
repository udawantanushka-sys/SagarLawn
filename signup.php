<?php
session_start();

// Database credentials
$host = "localhost";
$db = "sagarlawns";
$user = "root";
$pass = "";

// Connect to MySQL
$conn = new mysqli($host, $user, $pass, $db , 3308);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Track signup success
$showSuccess = false;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['signup'])) {
    $username = htmlspecialchars(trim($_POST['username']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if passwords match
    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match!'); window.location.href='signup.html';</script>";
        exit();
    }

    // Check if username or email already exists
    $checkStmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $checkStmt->bind_param("ss", $username, $email);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {
        echo "<script>alert('Username or Email already exists!'); window.location.href='signup.html';</script>";
        exit();
    }
    $checkStmt->close();

    // Hash password and insert
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hashedPassword);

    if ($stmt->execute()) {
        $showSuccess = true;
    } else {
        echo "
        <div class='min-h-screen flex items-center justify-center bg-red-100'>
            <div class='bg-white border border-red-300 shadow-lg rounded-lg p-8 max-w-md text-center'>
                <h2 class='text-2xl font-bold text-red-700 mb-4'>Signup Failed</h2>
                <p class='text-gray-700 mb-2'>Oops! Something went wrong:</p>
                <p class='text-sm text-red-500'>" . htmlspecialchars($stmt->error) . "</p>
                <a href='signup.html' class='inline-block mt-4 px-6 py-2 bg-red-500 text-white font-semibold rounded hover:bg-red-600 transition'>
                    Try Again
                </a>
            </div>
        </div>";
    }

    $stmt->close();
}
$conn->close();
?>

<?php if ($showSuccess): ?>
<!-- ✅ Signup Success Modal -->
<style>
    .modal-overlay {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }
    .modal-content {
        background: white;
        padding: 30px;
        border-radius: 12px;
        max-width: 400px;
        text-align: center;
        font-family: 'Segoe UI', sans-serif;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        animation: fadeIn 0.4s ease;
    }
    .modal-content h2 {
        font-size: 22px;
        margin-bottom: 10px;
        font-weight: bold;
    }
    .modal-content p {
        margin-bottom: 20px;
        color: #333;
    }
    .modal-content a {
        background-color: #4CAF50;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        transition: background-color 0.3s ease;
        display: inline-block;
    }
    .modal-content a:hover {
        background-color: #45a049;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }
</style>

<div class="modal-overlay">
    <div class="modal-content">
        <h2>Signup Successful!</h2>
        <p>Your account has been created. Please login.</p>
        <a href="index.html">Go to Login</a>
    </div>
</div>
<?php endif; ?>
