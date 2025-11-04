<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$db_name = "parkingsystem";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$db_name;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $query = "
        SELECT 
            p.id,
            p.name,
            p.location_lat,
            p.location_lon,
            p.total_slots,
            (p.total_slots - IFNULL(active.count, 0)) AS available_slots
        FROM parking_lots p
        LEFT JOIN (
            SELECT 
                location,
                COUNT(*) AS count
            FROM booking
            WHERE NOW() BETWEEN start_time AND end_time
            GROUP BY location
        ) AS active
        ON active.location = p.name
    ";

    $stmt = $pdo->prepare($query);
    $stmt->execute();

    $locations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: application/json');
    echo json_encode($locations);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
