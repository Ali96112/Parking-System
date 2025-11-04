<?php
session_start();

include('../header.php');
include('../navbar.php');

$host = "localhost";
$db = "parkingsystem";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM sensor_data ORDER BY location_id ASC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Live Sensor Status</title>
  <meta http-equiv="refresh" content="10">
  <style>
    .available { color: green; font-weight: bold; }
    .not-available { color: red; font-weight: bold; }

      .status-container {
        margin-top: 0;
        margin-bottom: 10px;
        padding: 20px;
        max-width: 1100px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        position: absolute;
        top: 60px; /* Adjust based on your navbar height */
        right: 30px;
        left: 200px;
        z-index: 100;
      }

      table {
        margin: 0;
      }
      </style>
    </head>
    <body>
    <div class="container-fluid px-8">
      <div class="status-container mx-auto">
        <div class="row">
          <div class="col-md-12">
            <h1 class="text-center">Live Sensor Status</h1>
          </div>
        </div>
      <h3 class="mb-3 text-center">Live Parking Slot Status</h3>
      <table class="table table-bordered table-striped text-center" style="margin-top: 0;">
        <thead class="thead-dark">
        <tr>
          <th>Location ID</th>
          <th>Distance (cm)</th>
          <th>Status</th>
          <th>Total Slots</th>
          <th>Last Updated</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['location_id'] ?></td>
          <td><?= $row['distance_cm'] ?></td>
          <td class="<?= ($row['status'] == 'Available') ? 'available' : 'not-available' ?>">
            <?= $row['status'] ?>
          </td>
          <td><?= $row['slot_id'] ?? '-' ?></td>
          <td><?= $row['last_updated'] ?? '-' ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
