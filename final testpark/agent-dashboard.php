<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['agent_logged_in'])) {
    header("Location: login.php");
    exit();
}

$booking = null;
$amount = null;
$not_found = false;

if (isset($_POST['check'])) {
    $reference_code = mysqli_real_escape_string($conn, $_POST['reference_code']);

    $query = "SELECT * FROM booking WHERE reference_code = '$reference_code'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $booking = mysqli_fetch_assoc($result);

        $booking_id = $booking['booking_id'];
        $transaction_query = "SELECT amount FROM transactions WHERE booking_id = '$booking_id'";
        $transaction_result = mysqli_query($conn, $transaction_query);

        if (mysqli_num_rows($transaction_result) > 0) {
            $row = mysqli_fetch_assoc($transaction_result);
            $amount = $row['amount'];
        } else {
            $amount = "Not found";
        }
    } else {
        $not_found = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lot Agent Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f0f4f8;
        }
        .card-header {
            font-weight: bold;
        }
        .highlight-card {
            background: #e9f9ee;
            border-left: 6px solid #198754;
        }
        .alert-icon {
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card border-0 shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">🔍 Lot Agent Dashboard</h4>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label for="reference_code" class="form-label">Reference Code</label>
                                <input type="text" class="form-control" id="reference_code" name="reference_code" placeholder="Enter booking reference..." required>
                            </div>
                            <button type="submit" name="check" class="btn btn-primary w-100">Check Booking</button>
                        </form>
                    </div>
                </div>

                <?php if ($booking): ?>
                    <div class="card mt-4 highlight-card border-success shadow-sm">
                        <div class="card-header bg-success text-white">
                            ✅ Booking Details
                        </div>
                        <div class="card-body">
                            <p><strong>Name:</strong> <?= $booking['name'] ?></p>
                            <p><strong>Location:</strong> <?= $booking['location'] ?></p>
                            <p><strong>Start Time:</strong> <?= $booking['start_time'] ?></p>
                            <p><strong>End Time:</strong> <?= $booking['end_time'] ?></p>
                            <p><strong>Total Price:</strong> $<?= $amount !== null ? $amount : 'N/A' ?></p>
                            <p><strong>Payment Method:</strong> <?= $booking['payment_method'] ?></p>
                           
                        </div>
                    </div>
                <?php elseif ($not_found): ?>
                    <div class="alert alert-danger mt-4 d-flex align-items-center" role="alert">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-x-circle alert-icon" viewBox="0 0 16 16">
                          <path d="M8 1a7 7 0 1 0 0 14A7 7 0 0 0 8 1zM4.646 4.646a.5.5 0 1 1 .708.708L5.207 6l.647.646a.5.5 0 0 1-.708.708L4.5 6.707l-.646.647a.5.5 0 0 1-.708-.708L3.793 6 3.146 5.354a.5.5 0 1 1 .708-.708L4.5 5.293l.646-.647z"/>
                        </svg>
                        <div>No booking found for that reference code.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
