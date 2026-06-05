<?php
$conn = new mysqli("localhost", "root", "", "sagarlawns" , 3308);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$bookingResult = $conn->query("SELECT * FROM bookings ORDER BY id DESC LIMIT 1");
$booking = $bookingResult->fetch_assoc();

$paymentResult = $conn->query("SELECT * FROM payments ORDER BY id DESC LIMIT 1");
$payment = $paymentResult->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Payment Receipt - Sagar Lawns</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background: linear-gradient(to right, #f8fafc, #e0f2f1);
    }
    @media print {
      body * {
        visibility: hidden;
      }

      #print-area, #print-area * {
        visibility: visible;
      }

      #print-area {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
      }

      .no-print {
        display: none;
      }
    }
  </style>
</head>
<body class="flex justify-center items-center min-h-screen px-4">

  <div class="bg-white/80 backdrop-blur-md border border-gray-200 rounded-3xl shadow-xl p-10 max-w-4xl w-full space-y-8" id="print-area">

    <!-- Header -->
    <div class="text-center">
      <img src="assets/Logo.png" alt="Sagar Lawns Logo" class="h-24 mx-auto mb-2">
      <h1 class="text-4xl font-extrabold text-green-700">Sagar Lawns</h1>
      <p class="text-lg text-gray-700 mt-1">Payment Receipt</p>
    </div>

    <!-- Payment Info -->
    <div class="text-center text-lg font-medium text-gray-800">
      ✅ <span class="text-green-700 font-bold">Payment Successful</span><br>
      Thank you <strong><?= htmlspecialchars($booking['name']) ?></strong> for your payment of ₹<?= $payment['amount'] ?>.
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
      <table class="table-auto w-full border border-gray-300 rounded-xl overflow-hidden text-sm">
        <thead class="bg-green-200 text-green-900 font-semibold">
          <tr>
            <th class="border px-4 py-2">Field</th>
            <th class="border px-4 py-2">Details</th>
          </tr>
        </thead>
        <tbody class="text-gray-800">
          <tr><td class="border px-4 py-2">Name</td><td class="border px-4 py-2"><?= htmlspecialchars($booking['name']) ?></td></tr>
          <tr><td class="border px-4 py-2">Email</td><td class="border px-4 py-2"><?= htmlspecialchars($booking['email']) ?></td></tr>
          <tr><td class="border px-4 py-2">Phone</td><td class="border px-4 py-2"><?= htmlspecialchars($booking['phone']) ?></td></tr>
          <tr><td class="border px-4 py-2">Event Type</td><td class="border px-4 py-2"><?= htmlspecialchars($booking['event_type']) ?></td></tr>
          <tr><td class="border px-4 py-2">Guest Count</td><td class="border px-4 py-2"><?= htmlspecialchars($booking['guest_count']) ?></td></tr>
          <tr><td class="border px-4 py-2">Decoration</td><td class="border px-4 py-2"><?= htmlspecialchars($booking['decoration']) ?></td></tr>
          <tr><td class="border px-4 py-2">Food</td><td class="border px-4 py-2"><?= htmlspecialchars($booking['food']) ?></td></tr>
          <tr><td class="border px-4 py-2">Check-in</td><td class="border px-4 py-2"><?= htmlspecialchars($booking['checkin']) ?></td></tr>
          <tr><td class="border px-4 py-2">Check-out</td><td class="border px-4 py-2"><?= htmlspecialchars($booking['checkout']) ?></td></tr>
          <tr><td class="border px-4 py-2">Paid At</td><td class="border px-4 py-2"><?= $payment['paid_at'] ?></td></tr>
          <tr><td class="border px-4 py-2">Amount Paid</td><td class="border px-4 py-2">₹<?= $payment['amount'] ?></td></tr>
        </tbody>
      </table>
    </div>

    <!-- Buttons -->
    <div class="text-center no-print space-y-3">
      <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white text-lg font-semibold px-8 py-3 rounded-xl transition-all duration-300">
        🖨️ Print Receipt
      </button>

      <br />

      <a href="home.html">
        <button class="bg-gray-800 hover:bg-black text-white text-lg font-semibold px-8 py-3 rounded-xl transition-all duration-300">
          🏠 Go to Home
        </button>
      </a>
    </div>

  </div>
</body>
</html>
