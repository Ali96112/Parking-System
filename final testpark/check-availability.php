<?php
header('Content-Type: application/json');
require_once 'config/db.php';

if (!isset($_GET['location_id'], $_GET['from'], $_GET['to'])) {
    echo json_encode(['error' => 'Missing parameters']);
    exit;
}

$location_id = intval($_GET['location_id']);
$from = $_GET['from'];
$to   = $_GET['to'];

// Step 1: Get total slots
$query_total = "SELECT total_slots, name FROM parking_lots WHERE id = ?";
$stmt = $conn->prepare($query_total);
$stmt->bind_param("i", $location_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['error' => 'Parking lot not found']);
    exit;
}

$row = $result->fetch_assoc();
$total_slots = $row['total_slots'];
$location_name = $row['name'];

// Step 2: Count overlapping bookings in this time range
$query_active = "
    SELECT COUNT(*) AS active
    FROM booking
    WHERE location = ?
    AND (
        (start_time <= ? AND end_time >= ?)  -- overlaps the time window
    )
";
$stmt2 = $conn->prepare($query_active);
$stmt2->bind_param("sss", $location_name, $to, $from); // notice: check overlap
$stmt2->execute();
$result2 = $stmt2->get_result();
$active = $result2->fetch_assoc()['active'];

$isFull = ($active >= $total_slots);
echo json_encode(['isFull' => $isFull]);
?>
