<?php
session_start();
include("../../config/db.php");


// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ADD OWNER
if (isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $plain_password = $_POST['password'];
    $password = password_hash($plain_password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO agent (name, email, password, plain_password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $password, $plain_password);
    if ($stmt->execute()) {
        $_SESSION['message'] = "Agent added successfully.";
        $_SESSION['msg_type'] = "success";
    } else {
        $_SESSION['message'] = "Error adding agent: " . $stmt->error;
        $_SESSION['msg_type'] = "danger";
    }
    header("Location: index.php");
    exit();
}

// DELETE AGENT
if (isset($_GET['delete'])) {
    $agent_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM agent WHERE id = ?");
    $stmt->bind_param("i", $agent_id);
    if ($stmt->execute()) {
        $_SESSION['message'] = "agent deleted successfully.";
        $_SESSION['msg_type'] = "success";
    } else {
        $_SESSION['message'] = "Error deleting agent: " . $stmt->error;
        $_SESSION['msg_type'] = "danger";
    }
    header("Location: index.php");
    exit();
}

// UPDATE AGENT
if (isset($_POST['update'])) {
    $id = intval($_POST['agent_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    if (!empty($_POST['password'])) {
        $plain_password = $_POST['password'];
        $password = password_hash($plain_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE agent SET name = ?, email = ?, password = ?, plain_password = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $name, $email, $password, $plain_password, $id);
    } else {
        $stmt = $conn->prepare("UPDATE agent SET name = ?, email = ? WHERE id = ?");
        $stmt->bind_param("ssi", $name, $email, $id);
    }

    if ($stmt->execute()) {
        $_SESSION['message'] = "Agent updated successfully.";
        $_SESSION['msg_type'] = "success";
    } else {
        $_SESSION['message'] = "Error updating agent: " . $stmt->error;
        $_SESSION['msg_type'] = "danger";
    }
    header("Location: index.php");
    exit();
}

// EDIT FORM PRE-FILL
$edit_agent = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM agent WHERE id = $edit_id");
    if ($result && mysqli_num_rows($result) > 0) {
        $edit_agent = mysqli_fetch_assoc($result);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Agents</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html {
            height: 100%;
            margin: 0;
        }
        .layout {
            display: flex;
            height: 100%;
        }
        .sidebar {
            width: 250px;
            background: #f8f9fa;
            padding: 20px;
        }
        .content {
            flex-grow: 1;
            padding: 30px;
            overflow-y: auto;
        }
    </style>
</head>
<body>

<div class="layout">
    <div class="sidebar">
        <?php include("../navbar.php"); ?>
    </div>

    <div class="content">
        <h2 class="mb-4">Lot Agent Management</h2>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?= $_SESSION['msg_type'] ?> alert-dismissible fade show" role="alert">
                <?= $_SESSION['message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['message'], $_SESSION['msg_type']); ?>
        <?php endif; ?>

        <!-- Form -->
        <form method="post" action="index.php" class="row g-3 mb-4">
            <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Agent Name" required></div>
            <div class="col-md-3"><input type="email" name="email" class="form-control" placeholder="Agent Email" required></div>
            <div class="col-md-3"><input type="password" name="password" class="form-control" placeholder="Agent Password" required></div>
            <div class="col-md-3"><button type="submit" name="add" class="btn btn-success w-100">Add Lot Agent</button></div>
        </form>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Password (Plain)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM agent ORDER BY id DESC";
                    $result = mysqli_query($conn, $query);

                    if (!$result) {
                        echo '<tr><td colspan="5"><div class="alert alert-danger">Query Error: ' . mysqli_error($conn) . '</div></td></tr>';
                    } elseif (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>" . htmlspecialchars($row['name']) . "</td>
                                    <td>" . htmlspecialchars($row['email']) . "</td>
                                    <td>" . htmlspecialchars($row['plain_password']) . "</td>
                                    <td>
                                        <a href='index.php?edit={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
                                        <a href='index.php?delete={$row['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Are you sure?');\">Delete</a>
                                    </td>
                                </tr>";
                        }
                    } else {
                        echo '<tr><td colspan="5" class="text-center">No agents found.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Edit Card -->
        <?php if ($edit_agent): ?>
        <div class="card mt-4">
            <div class="card-header bg-primary text-white">Edit Agent (ID: <?= $edit_agent['id'] ?>)</div>
            <div class="card-body">
                <form method="post" action="index.php">
                    <input type="hidden" name="agent_id" value="<?= $edit_agent['id'] ?>">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($edit_agent['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($edit_agent['email']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password (Leave blank to keep current)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <button type="submit" name="update" class="btn btn-success">Update Agent</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>