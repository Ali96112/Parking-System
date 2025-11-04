<?php
require_once '../config/db.php';

try {
    function createBooking($pdo, $user_id, $slot_id, $name, $email, $phone, $license, $location, $payment_method, $start_time, $end_time, $reference_code) {
        $sql = "INSERT INTO booking (user_id, slot_id, name, email, phone, license, location, payment_method, start_time, end_time, reference_code)
                VALUES (:user_id, :slot_id, :name, :email, :phone, :license, :location, :payment_method, :start_time, :end_time, :reference_code)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':user_id' => $user_id,
            ':slot_id' => $slot_id,
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone,
            ':license' => $license,
            ':location' => $location,
            ':payment_method' => $payment_method,
            ':start_time' => $start_time,
            ':end_time' => $end_time,
            ':reference_code' => $reference_code
        ]);


        // CREATE
        if (isset($_POST['create'])) {
            $ref = "REF" . rand(100000, 999999);
            createBooking(
                $pdo,
                $_POST['user_id'],
                $_POST['slot_id'],
                $_POST['name'],
                $_POST['email'],
                $_POST['phone'],
                $_POST['license'],
                $_POST['location'],
                $_POST['payment_method'],
                $_POST['start_time'],
                $_POST['end_time'],
                $ref
            );
            header("Location: index.php");
            exit;
        }
    }

    // DELETE SINGLE
    if (isset($_GET['delete'])) {
        $bookingId = $_GET['delete'];
        $stmt1 = $pdo->prepare("DELETE FROM transactions WHERE booking_id = :id");
        $stmt1->execute([':id' => $bookingId]);

        $stmt2 = $pdo->prepare("DELETE FROM booking WHERE booking_id = :id");
        $stmt2->execute([':id' => $bookingId]);

        header("Location: index.php");
        exit;
    }

    // READ BOOKINGS
    function readBookings($pdo) {
        $sql = "SELECT * FROM booking ORDER BY booking_created_at DESC";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    $bookings = readBookings($pdo);

} catch (PDOException $e) {
    die("ERROR: Could not execute CRUD operations. " . $e->getMessage());
}
?>

<!-- HTML START -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid p-3">
    <div class="row">
        <div class="col-md-2">
            <?php include '../navbar.php'; ?>
        </div>
        <div class="col-md-10">
            <h1 class="mb-4">Bookings</h1>

            <!-- Add + Delete Form -->
            <form method="POST" class="mb-4">
                <div class="row g-2">
                    <div class="col-md-2"><input type="number" name="user_id" class="form-control" placeholder="User ID" required></div>
                    <div class="col-md-2"><input type="number" name="slot_id" class="form-control" placeholder="Slot ID" required></div>
                    <div class="col-md-2"><input type="text" name="name" class="form-control" placeholder="Name" required></div>
                    <div class="col-md-2"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
                    <div class="col-md-2"><input type="number" name="phone" class="form-control" placeholder="Phone" required></div>
                    <div class="col-md-2"><input type="text" name="license" class="form-control" placeholder="License Plate" required></div>
                    <div class="col-md-2"><input type="text" name="location" class="form-control" placeholder="Location" required></div>
                    <div class="col-md-2">
                        <select name="payment_method" class="form-select" required>
                            <option value="Bank Account">Bank Account</option>
                            <option value="Whish Money">Whish Money</option>
                            <option value="on arrive">On Arrive</option>
                        </select>
                    </div>
                    <div class="col-md-2"><input type="datetime-local" name="start_time" class="form-control" required></div>
                    <div class="col-md-2"><input type="datetime-local" name="end_time" class="form-control" required></div>
                    <div class="col-md-4 d-flex align-items-center gap-2 mt-1">
                        <button type="submit" name="create" class="btn btn-primary rounded-pill px-4">Add Booking</button>
                      
                    </div>
                </div>
            </form>

            <!-- Booking Table -->
            <table class="table table-bordered table-striped mt-3">
                <thead class="table-dark">
                <tr>
                    <th>Booking ID</th>
                    <th>User ID</th>
                    <th>Slot ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>License</th>
                    <th>Location</th>
                    <th>Payment</th>
                    <th>Start</th>
                    <th>End</th>
                    <th>Ref Code</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?= htmlspecialchars($booking['booking_id']) ?></td>
                        <td><?= htmlspecialchars($booking['user_id']) ?></td>
                        <td><?= htmlspecialchars($booking['slot_id']) ?></td>
                        <td><?= htmlspecialchars($booking['name']) ?></td>
                        <td><?= htmlspecialchars($booking['email']) ?></td>
                        <td><?= htmlspecialchars($booking['phone']) ?></td>
                        <td><?= htmlspecialchars($booking['license']) ?></td>
                        <td><?= htmlspecialchars($booking['location']) ?></td>
                        <td><?= htmlspecialchars($booking['payment_method']) ?></td>
                        <td><?= htmlspecialchars($booking['start_time']) ?></td>
                        <td><?= htmlspecialchars($booking['end_time']) ?></td>
                        <td><?= htmlspecialchars($booking['reference_code']) ?></td>
                        <td><?= htmlspecialchars($booking['booking_created_at']) ?></td>
                        <td>
                            <a href="?delete=<?= $booking['booking_id'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Are you sure you want to delete this booking?');">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
