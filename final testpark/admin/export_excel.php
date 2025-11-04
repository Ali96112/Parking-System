<?php
require './config/db.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=bookings_export.xls");

echo "ID\tName\tEmail\tLicense\tLocation\tEntry\tExit\tPayment\tReference\tAmount\n";

$query = $pdo->query("
  SELECT b.*, t.amount 
  FROM booking b
  LEFT JOIN transactions t ON b.booking_id = t.booking_id
");

while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
    echo "{$row['booking_id']}\t{$row['name']}\t{$row['email']}\t{$row['license']}\t{$row['location']}\t{$row['start_time']}\t{$row['end_time']}\t{$row['payment_method']}\t{$row['reference_code']}\t" . ($row['amount'] ?? 'N/A') . "\n";
}
exit();
