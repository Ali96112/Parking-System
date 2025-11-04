<?php
require_once 'config/db.php';

if (!isset($_GET['ref'])) {
    echo "Reference code is missing.";
    exit();
}

$ref_code = mysqli_real_escape_string($conn, $_GET['ref']);

$bookingQuery = "SELECT b.*, t.amount, t.payment_method 
                 FROM booking b
                 LEFT JOIN transactions t ON b.booking_id = t.booking_id
                 WHERE b.reference_code = '$ref_code'";

$result = mysqli_query($conn, $bookingQuery);

if (mysqli_num_rows($result) === 0) {
    echo "No booking found for this reference code.";
    exit();
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Print Booking Details</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f9f9f9; }
        h1 { text-align: center; }
        .details { max-width: 700px; margin: 0 auto; background: #fff; padding: 30px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .details table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .details th, .details td { padding: 10px; border: 1px solid #ccc; text-align: left; }
        .buttons { text-align: center; margin-top: 30px; }
        .buttons button, .buttons a { margin: 0 10px; padding: 10px 20px; font-size: 16px; text-decoration: none; border: none; cursor: pointer; }
        .print-btn { background-color: #007bff; color: white; }
        .home-btn { background-color: #6c757d; color: white; }
    </style>
</head>
<body>

    <h1>Booking Details</h1>

    <div class="details">
        <table>
            <tr><th>Reference Code</th><td><?= $row['reference_code'] ?></td></tr>
            <tr><th>Name</th><td><?= $row['name'] ?></td></tr>
            <tr><th>Email</th><td><?= $row['email'] ?></td></tr>
            <tr><th>Phone</th><td><?= $row['phone'] ?></td></tr>
            <tr><th>License</th><td><?= $row['license'] ?></td></tr>
            <tr><th>Location</th><td><?= $row['location'] ?></td></tr>
            <tr><th>Start Time</th><td><?= $row['start_time'] ?></td></tr>
            <tr><th>End Time</th><td><?= $row['end_time'] ?></td></tr>
            <tr><th>Payment Method</th><td><?= $row['payment_method'] ?></td></tr>
            <tr><th>Total Amount</th><td>$<?= number_format($row['amount'], 2) ?></td></tr>
        </table>

        <div class="buttons">
            <button class="print-btn" onclick="window.print()">Print this page</button>
            <a href="index.php" class="home-btn">Back to Home</a>
        </div>
    </div>

</body>
</html>
