<?php
require_once 'config/db.php';

// Validate inputs
if (!isset($_GET['location'], $_GET['from'], $_GET['to'])) {
    die("Missing parameters.");
}

$location_id = (int) $_GET['location'];
$from = $_GET['from'];
$to   = $_GET['to'];

// 1. Get location name and total_slots
$stmt = $conn->prepare("SELECT name, total_slots FROM parking_lots WHERE id = ?");
$stmt->bind_param("i", $location_id);
$stmt->execute();
$result = $stmt->get_result();
$lot = $result->fetch_assoc();

if (!$lot) {
    die("Location not found.");
}

$location_name = $lot['name'];
$total_slots = (int) $lot['total_slots'];

// 2. Count how many bookings overlap with requested time
$stmt2 = $conn->prepare("
    SELECT COUNT(*) AS overlapping 
    FROM booking 
    WHERE location = ? 
      AND (
        (start_time < ? AND end_time > ?) -- overlapping the requested interval
      )
");
$stmt2->bind_param("sss", $location_name, $to, $from);
$stmt2->execute();
$result2 = $stmt2->get_result();
$data = $result2->fetch_assoc();

$overlapping = (int) $data['overlapping'];
$available = max($total_slots - $overlapping, 0);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Future Availability - <?= htmlspecialchars($location_name) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h2 class="text-center mb-4">📅 Availability for <strong><?= htmlspecialchars($location_name) ?></strong></h2>

  <div class="card p-4 text-center shadow">
    <p><strong>Your Requested Time:</strong><br>
      From: <code><?= htmlspecialchars($from) ?></code><br>
      To: <code><?= htmlspecialchars($to) ?></code>
    </p>

    <p><strong>Total Slots:</strong> <?= $total_slots ?></p>
    <p><strong>Overlapping Bookings:</strong> <?= $overlapping ?></p>
    <p><strong>Available:</strong>
      <span class="<?= $available > 0 ? 'text-success fw-bold' : 'text-danger fw-bold' ?>">
        <?= $available ?>
      </span>
    </p>
  </div>

  <div class="text-center mt-4">
    <a href="book-now.php" class="btn btn-primary">← Back to Booking</a>
  </div>
</div>
</body>
</html>
