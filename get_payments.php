<?php
$conn = new mysqli("localhost", "root", "", "sagarlawns" , 3308);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Order by ID ascending
$sql = "SELECT id, name, email, receipt_path, amount, paid_at FROM payments ORDER BY id ASC";
$result = $conn->query($sql);

echo "<h2 style='margin-bottom: 20px;'>💳 Payment Records</h2>";
echo "<div style='overflow-x:auto;'>";
echo "<table border='1' cellpadding='10' cellspacing='0' style='width:100%; background: #fff; border-collapse: collapse; box-shadow: 0 0 10px rgba(0,0,0,0.1);'>
        <thead style='background-color:#001f54; color:white;'>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Receipt</th>
            <th>Amount (₹)</th>
            <th>Paid At</th>
          </tr>
        </thead>
        <tbody>";

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>
              <a href='{$row['receipt_path']}' target='_blank'>
                <img src='{$row['receipt_path']}' alt='Receipt' style='height:50px;border-radius:4px;'/>
              </a>
            </td>
            <td>₹{$row['amount']}</td>
            <td>{$row['paid_at']}</td>
          </tr>";
  }
} else {
  echo "<tr><td colspan='6' style='text-align:center;'>No payments found.</td></tr>";
}

echo "</tbody></table>";
echo "</div>";

$conn->close();
?>
