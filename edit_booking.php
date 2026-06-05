<?php
$conn = new mysqli("localhost", "root", "", "sagarlawns" , 3308);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];
$sql = "SELECT * FROM bookings WHERE id = $id";
$result = $conn->query($sql);
if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
} else {
    echo "Booking not found.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $event_type = $_POST['event_type'];
    $guest_count = $_POST['guest_count'];
    $decoration = $_POST['decoration'];
    $food = $_POST['food'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];

    $update = "UPDATE bookings SET 
                name='$name', email='$email', phone='$phone', 
                event_type='$event_type', guest_count='$guest_count', 
                decoration='$decoration', food='$food', 
                checkin='$checkin', checkout='$checkout' 
                WHERE id=$id";

    if ($conn->query($update)) {
        echo "<script>alert('Booking updated successfully!'); window.location.href='admin-dashboard.html';</script>";
    } else {
        echo "Error updating: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Booking</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #9D50BB, #6E48AA);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .form-container {
      width: 90%;
      max-width: 1000px;
      background: linear-gradient(to right, #d4145a, #fbb03b);
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    }

    h2 {
      text-align: center;
      color: white;
      margin-bottom: 30px;
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .form-section {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    label {
      color: white;
      font-weight: bold;
    }

    input, select {
      padding: 12px;
      border: none;
      border-radius: 8px;
      background-color: #ffc2e2;
      font-size: 16px;
    }

    .form-footer {
      text-align: center;
      margin-top: 30px;
    }

    button {
      background-color: #6a11cb;
      background-image: linear-gradient(to right, #2575fc, #6a11cb);
      color: white;
      padding: 12px 30px;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      opacity: 0.9;
    }

    @media (max-width: 768px) {
      .form-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

<div class="form-container">
  <h2>EDIT BOOKING</h2>
  <form method="post">
    <div class="form-grid">
      <div class="form-section">
        <label>Full Name</label>
        <input type="text" name="name" value="<?php echo $row['name']; ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo $row['email']; ?>" required>

        <label>Phone</label>
        <!-- ✅ Updated to restrict exactly 10 digits -->
        <input 
          type="text" 
          name="phone" 
          value="<?php echo $row['phone']; ?>" 
          required 
          pattern="\d{10}" 
          maxlength="10" 
          title="Enter exactly 10-digit mobile number"
        >
      </div>

      <div class="form-section">
        <label>Event Type</label>
        <input type="text" name="event_type" value="<?php echo $row['event_type']; ?>" required>

        <label>Guest Count</label>
        <input type="number" name="guest_count" value="<?php echo $row['guest_count']; ?>" required>

        <label>Decoration Type</label>
        <input type="text" name="decoration" value="<?php echo $row['decoration']; ?>" required>
      </div>

      <div class="form-section">
        <label>Food Services</label>
        <input type="text" name="food" value="<?php echo $row['food']; ?>" required>
      </div>

      <div class="form-section">
        <label>Check-in</label>
        <input type="date" name="checkin" id="checkin" value="<?php echo $row['checkin']; ?>" required>

        <label>Check-out</label>
        <input type="date" name="checkout" id="checkout" value="<?php echo $row['checkout']; ?>" required>
      </div>
    </div>

    <div class="form-footer">
      <button type="submit">Update Booking</button>
    </div>
  </form>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const today = new Date().toISOString().split('T')[0];

    const checkinInput = document.querySelector('input[name="checkin"]');
    const checkoutInput = document.querySelector('input[name="checkout"]');

    checkinInput.setAttribute('min', today);

    function updateCheckoutMin() {
      const checkinDate = checkinInput.value;
      if (checkinDate) {
        checkoutInput.setAttribute('min', checkinDate);
        if (checkoutInput.value < checkinDate) {
          checkoutInput.value = checkinDate;
        }
      }
    }

    checkinInput.addEventListener('change', updateCheckoutMin);
    updateCheckoutMin();

    document.querySelector('form').addEventListener('submit', function (e) {
      if (checkoutInput.value < checkinInput.value) {
        e.preventDefault();
        alert("Check-out date must be after or same as check-in date.");
      }
    });

    // ✅ Enforce 10-digit numeric input for phone
    const phoneInput = document.querySelector('input[name="phone"]');
    phoneInput.addEventListener('input', function () {
      this.value = this.value.replace(/\D/g, '').slice(0, 10); // Only digits, max 10
    });
  });
</script>

</body>
</html>