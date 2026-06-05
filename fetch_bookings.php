<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sagarlawns";

$conn = new mysqli($servername, $username, $password, $dbname , 3308);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM bookings";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
    echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
    echo "<td>" . htmlspecialchars($row['event_type']) . "</td>";
    echo "<td>" . htmlspecialchars($row['guest_count']) . "</td>";
    echo "<td>" . htmlspecialchars($row['decoration']) . "</td>";
    echo "<td>" . htmlspecialchars($row['food']) . "</td>";
    echo "<td>" . htmlspecialchars($row['checkin']) . "</td>";
    echo "<td>" . htmlspecialchars($row['checkout']) . "</td>";
    echo "<td class='status'>" . htmlspecialchars($row['status']) . "</td>";

    echo "<td>
        <div style='display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;'>
          <button 
            onclick='editBooking(" . $row['id'] . ")' 
            style='background-color:#2196F3; color:white; border:none; padding:6px 12px; border-radius:4px; cursor:pointer;'>
            Edit
          </button>

          <button 
            onclick='confirmBooking(this, " . $row['id'] . ")' 
            style='background-color:#4CAF50; color:white; border:none; padding:6px 12px; border-radius:4px; cursor:pointer;'>
            Confirm
          </button>

          <a 
            href='delete_booking.php?id=" . $row['id'] . "' 
            onclick=\"return confirm('Are you sure you want to delete this booking?')\" 
            style='background-color:#f44336; color:white; border:none; padding:6px 12px; border-radius:4px; cursor:pointer; text-decoration:none; display:inline-block;'>
            Delete
          </a>
        </div>
      </td>";


    echo "</tr>";
  }
} else {
  echo "<tr><td colspan='12'>No bookings found</td></tr>";
}

$conn->close();
?>
