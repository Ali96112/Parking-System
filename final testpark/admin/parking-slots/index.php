<?php
// Include database configuration
require_once '../config/db.php';

// Fetch parking slots
$stmt = $pdo->query("SELECT * FROM parking_slots");
$parkingSlots = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle delete operation
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM parking_slots WHERE id = ?")->execute([$id]);
    header("Location: index.php");
    exit;
}

// Handle add operation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $stmt = $pdo->prepare("INSERT INTO parking_slots (parking_lot_id, slot_number, status, sensor_id, time_stamp) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['parking_lot_id'],
        $_POST['slot_number'],
        $_POST['status'],
        $_POST['sensor_id'],
        date('Y-m-d H:i:s')
    ]);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parking Slots</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid p-3">
<div class="row">
        <div class="col-md-2">
            <?php include '../navbar.php'; ?>
        </div>
        <div class="col-md-10">
    <h1 class="mb-4">Parking Slots</h1>
    <form method="POST" class="mb-4">
        <div class="row g-3">
            <div class="col-md-2">
                <input type="number" name="parking_lot_id" class="form-control" placeholder="Parking Lot ID" required>
            </div>
            <div class="col-md-2">
                <input type="number" name="slot_number" class="form-control" placeholder="Slot Number" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="status" class="form-control" placeholder="Status" required>
            </div>
            <div class="col-md-2">
                <input type="number" name="sensor_id" class="form-control" placeholder="Sensor ID">
            </div>
            <div class="col-md-3">
                <button type="submit" name="add" class="btn btn-primary w-100">Add Slot</button>
            </div>
        </div>
    </form>
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Parking Lot ID</th>
            <th>Slot Number</th>
            <th>Status</th>
            <th>Sensor ID</th>
            <th>Timestamp</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($parkingSlots as $slot): ?>
            <tr>
                <td><?= htmlspecialchars($slot['id']) ?></td>
                <td><?= htmlspecialchars($slot['parking_lot_id']) ?></td>
                <td><?= htmlspecialchars($slot['slot_number']) ?></td>
                <td><?= htmlspecialchars($slot['status']) ?></td>
                <td><?= htmlspecialchars($slot['sensor_id']) ?></td>
                <td><?= htmlspecialchars($slot['time_stamp']) ?></td>
                <td>
                    <a href="?delete=<?= $slot['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>