<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Room Booking | Hotel Four Seasons</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f3f4f6;
    }
    .container {
      padding: 20px;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      border-radius: 10px;
      overflow: hidden;
    }
    th, td {
      padding: 12px 16px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }
    th {
      background-color: #1e293b;
      color: white;
    }
    td {
      background-color: #f9fafb;
    }
    .btn {
      padding: 6px 12px;
      border: none;
      border-radius: 6px;
      color: white;
      cursor: pointer;
      font-size: 14px;
      margin-right: 5px;
    }
    .edit-btn {
      background-color: #3b82f6;
    }
    .confirm-btn {
      background-color: #10b981;
    }
    .delete-btn {
      background-color: #ef4444;
    }
    .status-confirmed {
      color: green;
      font-weight: bold;
    }
    .status-not-confirmed {
      color: red;
      font-weight: bold;
    }
  </style>
</head>
<body>
<div class="container">
  <h2>Room Booking Details</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Event Type</th>
        <th>Guest Count</th>
        <th>Decoration</th>
        <th>Food</th>
        <th>Check-In</th>
        <th>Check-Out</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $conn = new mysqli("localhost", "root", "", "sagarlawns" , 3308);
      if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
      }

      $sql = "SELECT * FROM bookings";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "<tr>";
          echo "<td>{$row['id']}</td>";
          echo "<td>{$row['name']}</td>";
          echo "<td>{$row['email']}</td>";
          echo "<td>{$row['phone']}</td>";
          echo "<td>{$row['event_type']}</td>";
          echo "<td>{$row['guest_count']}</td>";
          echo "<td>{$row['decoration']}</td>";
          echo "<td>{$row['food']}</td>";
          echo "<td>{$row['checkin']}</td>";
          echo "<td>{$row['checkout']}</td>";
          echo "<td class='" . ($row['status'] === 'Confirm' ? "status-confirmed" : "status-not-confirmed") . "'>{$row['status']}</td>";
          echo "<td>
                  <a href='editbooking.php?id={$row['id']}' class='btn edit-btn'>Edit</a>
                  <a href='confirmbooking.php?id={$row['id']}' class='btn confirm-btn'>Confirm</a>
                  <a href='deletebooking.php?id={$row['id']}' class='btn delete-btn' onclick=\"return confirm('Are you sure to delete this booking?');\">Delete</a>
                </td>";
          echo "</tr>";
        }
      } else {
        echo "<tr><td colspan='12' style='text-align:center;'>No bookings found.</td></tr>";
      }

      $conn->close();
      ?>
    </tbody>
  </table>
</div>
</body>
</html>
