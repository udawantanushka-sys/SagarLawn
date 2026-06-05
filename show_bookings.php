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

// Fetch bookings
$sql = "SELECT * FROM bookings";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Room Bookings</title>
  <style>
    body { font-family: Arial; background: #f5f7fa; padding: 20px; }
    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 12px 15px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }
    th {
      background: #283593;
      color: white;
    }
    tr:hover { background-color: #f1f1f1; }
    .btn {
      padding: 6px 12px;
      margin: 2px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    .edit-btn { background-color: #2196F3; color: white; }
    .delete-btn { background-color: #f44336; color: white; }
    .confirm-btn { background-color: #4CAF50; color: white; }
  </style>
</head>
<body>

<h2>Room Booking Records</h2>

<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Event Type</th>
    <th>Guests</th>
    <th>Decoration</th>
    <th>Food</th>
    <th>Check-In</th>
    <th>Check-Out</th>
    <th>Status</th>
    <th>Action</th>
  </tr>
  <?php while($row = $result->fetch_assoc()): ?>
  <tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['phone'] ?></td>
    <td><?= $row['event_type'] ?></td>
    <td><?= $row['guest_count'] ?></td>
    <td><?= $row['decoration'] ?></td>
    <td><?= $row['food'] ?></td>
    <td><?= $row['checkin'] ?></td>
    <td><?= $row['checkout'] ?></td>
    <td><?= $row['status'] ?></td>
    <td>
      <a href="confirm_booking.php?id=<?= $row['id'] ?>" class="btn confirm-btn">Confirm</a>
      <a href="editbooking.php?id=<?= $row['id'] ?>" class="btn edit-btn">Edit</a>
      <a href="deletebooking.php?id=<?= $row['id'] ?>" class="btn delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
    </td>
  </tr>
  <?php endwhile; ?>
</table>

</body>
</html>

<?php $conn->close(); ?>
