<?php
$host = "localhost";
$db = "parkingsystem";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Show all errors
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_GET['distance']) && isset($_GET['location_id']) && isset($_GET['status'])) {
    $distance = floatval($_GET['distance']);
    $location_id = intval($_GET['location_id']);
    $status = urldecode($_GET['status']);

    // DEBUG LOG
    echo "Received: distance=$distance, location_id=$location_id, status=$status<br>";

    $stmt = $conn->prepare("
        INSERT INTO sensor_data (location_id, distance_cm, status)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE distance_cm = ?, status = ?
    ");

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("isdss", $location_id, $distance, $status, $distance, $status);

    if ($stmt->execute()) {
        echo "Row inserted or updated successfully.";
    } else {
        echo "Execute failed: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Missing one or more required parameters.";
}
?>
