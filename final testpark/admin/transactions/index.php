<?php
require_once '../config/db.php';

// Handle Add Transaction (CREATE)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, booking_id, amount, payment_status, payment_method, transaction_time, payment_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['user_id'],
        $_POST['booking_id'],
        $_POST['amount'],
        $_POST['payment_status'],
        $_POST['payment_method'],
        $_POST['transaction_time'],
        $_POST['payment_id']
    ]);
    header("Location: index.php");
    exit;
}

// Handle Edit Transaction (UPDATE)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
    $stmt = $pdo->prepare("UPDATE transactions SET user_id = ?, booking_id = ?, amount = ?, payment_status = ?, payment_method = ?, transaction_time = ?, payment_id = ? WHERE id = ?");
    $stmt->execute([
        $_POST['user_id'],
        $_POST['booking_id'],
        $_POST['amount'],
        $_POST['payment_status'],
        $_POST['payment_method'],
        $_POST['transaction_time'],
        $_POST['payment_id'],
        $_POST['id']
    ]);
    header("Location: index.php");
    exit;
}

// Handle Delete Transaction (DELETE)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ?");
    $stmt->execute([$_POST['id']]);
    header("Location: index.php");
    exit;
}

// Fetch all transactions (READ)
$stmt = $pdo->prepare("SELECT * FROM transactions");
$stmt->execute();
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid p-3">
<div class="row">
        <div class="col-md-2">
            <?php include '../navbar.php'; ?>
        </div>
        <div class="col-md-10">
    <h2 class="mb-4">Transactions</h2>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addTransactionModal">Add Transaction</button>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>User ID</th>
                <th>Booking ID</th>
                <th>Amount</th>
                <th>Payment Status</th>
                <th>Payment Method</th>
                <th>Transaction Time</th>
                <th>Payment ID</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($transactions as $transaction): ?>
                <tr>
                    <td><?= htmlspecialchars($transaction['id']) ?></td>
                    <td><?= htmlspecialchars($transaction['user_id']) ?></td>
                    <td><?= htmlspecialchars($transaction['booking_id']) ?></td>
                    <td><?= htmlspecialchars($transaction['amount']) ?></td>
                    <td><?= htmlspecialchars($transaction['payment_status']) ?></td>
                    <td><?= htmlspecialchars($transaction['payment_method']) ?></td>
                    <td><?= htmlspecialchars($transaction['transaction_time']) ?></td>
                    <td><?= htmlspecialchars($transaction['payment_id']) ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editTransactionModal<?= $transaction['id'] ?>">Edit</button>
                        <form method="POST" style="display:inline-block;">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $transaction['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>

                <!-- Edit Transaction Modal -->
                <div class="modal fade" id="editTransactionModal<?= $transaction['id'] ?>" tabindex="-1" aria-labelledby="editTransactionModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST">
                                <input type="hidden" name="action" value="edit">
                                <input type="hidden" name="id" value="<?= $transaction['id'] ?>">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editTransactionModalLabel">Edit Transaction</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="user_id" class="form-label">User ID</label>
                                        <input type="number" class="form-control" name="user_id" value="<?= htmlspecialchars($transaction['user_id']) ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="booking_id" class="form-label">Booking ID</label>
                                        <input type="number" class="form-control" name="booking_id" value="<?= htmlspecialchars($transaction['booking_id']) ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="amount" class="form-label">Amount</label>
                                        <input type="text" class="form-control" name="amount" value="<?= htmlspecialchars($transaction['amount']) ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="payment_status" class="form-label">Payment Status</label>
                                        <input type="text" class="form-control" name="payment_status" value="<?= htmlspecialchars($transaction['payment_status']) ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="payment_method" class="form-label">Payment Method</label>
                                        <input type="text" class="form-control" name="payment_method" value="<?= htmlspecialchars($transaction['payment_method']) ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="transaction_time" class="form-label">Transaction Time</label>
                                        <input type="datetime-local" class="form-control" name="transaction_time" value="<?= htmlspecialchars(date('Y-m-d\TH:i', strtotime($transaction['transaction_time']))) ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="payment_id" class="form-label">Payment ID</label>
                                        <input type="number" class="form-control" name="payment_id" value="<?= htmlspecialchars($transaction['payment_id']) ?>">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Save Changes</button>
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
<!-- Add Transaction Modal -->
<div class="modal fade" id="addTransactionModal" tabindex="-1" aria-labelledby="addTransactionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-header">
                    <h5 class="modal-title" id="addTransactionModalLabel">Add Transaction</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="user_id" class="form-label">User ID</label>
                        <input type="number" class="form-control" name="user_id" required>
                    </div>
                    <div class="mb-3">
                        <label for="booking_id" class="form-label">Booking ID</label>
                        <input type="number" class="form-control" name="booking_id" required>
                    </div>
                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount</label>
                        <input type="text" class="form-control" name="amount" required>
                    </div>
                    <div class="mb-3">
                        <label for="payment_status" class="form-label">Payment Status</label>
                        <input type="text" class="form-control" name="payment_status" required>
                    </div>
                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Payment Method</label>
                        <input type="text" class="form-control" name="payment_method" required>
                    </div>
                    <div class="mb-3">
                        <label for="transaction_time" class="form-label">Transaction Time</label>
                        <input type="datetime-local" class="form-control" name="transaction_time" required>
                    </div>
                    <div class="mb-3">
                        <label for="payment_id" class="form-label">Payment ID</label>
                        <input type="number" class="form-control" name="payment_id">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add Transaction</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>