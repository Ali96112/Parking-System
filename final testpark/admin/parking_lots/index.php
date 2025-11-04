<?php
require_once '../config/db.php';

// Handle Create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create'])) {
    $name = $_POST['name'];
    $location_lon = $_POST['location_lon'];
    $location_lat = $_POST['location_lat'];
    $total_slots = $_POST['total_slots'];
    $admin_id = $_POST['admin_id'];

    $stmt = $pdo->prepare("INSERT INTO parking_lots (name, location_lon, location_lat, total_slots, total_stamp, admin_id) VALUES (?, ?, ?, ?, NOW(), ?)");
    $stmt->execute([$name, $location_lon, $location_lat, $total_slots, $admin_id]);
    header("Location: index.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM parking_lots WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $location_lon = $_POST['location_lon'];
    $location_lat = $_POST['location_lat'];
    $total_slots = $_POST['total_slots'];
    $admin_id = $_POST['admin_id'];

    $stmt = $pdo->prepare("UPDATE parking_lots SET name = ?, location_lon = ?, location_lat = ?, total_slots = ?, admin_id = ? WHERE id = ?");
    $stmt->execute([$name, $location_lon, $location_lat, $total_slots, $admin_id, $id]);
    header("Location: index.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM parking_lots");
$parking_lots = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parking Lots</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid p-3">
<div class="row">
        <div class="col-md-2">
            <?php include '../navbar.php'; ?>
        </div>
        <div class="col-md-10">
    <h1 class="mb-4">Parking Lots</h1>

    <form method="POST" class="mb-4">
        <div class="row g-3">
            <div class="col-md-3">
                <input type="text" name="name" class="form-control" placeholder="Name" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="location_lon" class="form-control" placeholder="Longitude" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="location_lat" class="form-control" placeholder="Latitude" required>
            </div>
            <div class="col-md-2">
                <input type="number" name="total_slots" class="form-control" placeholder="Total Slots" required>
            </div>
            <div class="col-md-2">
                <input type="number" name="admin_id" class="form-control" placeholder="Admin ID">
            </div>
            <div class="col-md-1">
                <button type="submit" name="create" class="btn btn-primary w-100">Add</button>
            </div>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Longitude</th>
            <th>Latitude</th>
            <th>Total Slots</th>
            <th>Timestamp</th>
            <th>Admin ID</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($parking_lots as $lot): ?>
            <tr>
                <td><?= htmlspecialchars($lot['id']) ?></td>
                <td><?= htmlspecialchars($lot['name']) ?></td>
                <td><?= htmlspecialchars($lot['location_lon']) ?></td>
                <td><?= htmlspecialchars($lot['location_lat']) ?></td>
                <td><?= htmlspecialchars($lot['total_slots']) ?></td>
                <td><?= htmlspecialchars($lot['total_stamp']) ?></td>
                <td><?= htmlspecialchars($lot['admin_id']) ?></td>
                <td>
                    <a href="?delete=<?= $lot['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $lot['id'] ?>">Edit</button>
                </td>
            </tr>

            <!-- Edit Modal -->
            <div class="modal fade" id="editModal<?= $lot['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form method="POST">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel">Edit Parking Lot</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="id" value="<?= $lot['id'] ?>">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($lot['name']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="location_lon" class="form-label">Longitude</label>
                                    <input type="text" name="location_lon" class="form-control" value="<?= htmlspecialchars($lot['location_lon']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="location_lat" class="form-label">Latitude</label>
                                    <input type="text" name="location_lat" class="form-control" value="<?= htmlspecialchars($lot['location_lat']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="total_slots" class="form-label">Total Slots</label>
                                    <input type="number" name="total_slots" class="form-control" value="<?= htmlspecialchars($lot['total_slots']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="admin_id" class="form-label">Admin ID</label>
                                    <input type="number" name="admin_id" class="form-control" value="<?= htmlspecialchars($lot['admin_id']) ?>">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" name="update" class="btn btn-primary">Save changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>