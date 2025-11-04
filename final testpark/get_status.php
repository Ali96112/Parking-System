<?php
$host = "localhost";
$db = "parkingsystem";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed");
}

$location_id = isset($_GET['location_id']) ? intval($_GET['location_id']) : 0;

if ($location_id === 10) {
    $result = $conn->query("SELECT distance_cm FROM sensor_data WHERE location_id = 10 ORDER BY id DESC LIMIT 1");

    if ($result && $row = $result->fetch_assoc()) {
        $distance = floatval($row['distance_cm']);
        echo ($distance > 20) ? "Available" : "Not Available";
    } else {
        echo "Not Available"; // fallback if no data yet
    }
} else {
    echo "Not Available"; // fallback if wrong location_id
}
?>
