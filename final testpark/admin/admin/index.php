<?php
include_once '../config/db.php';

if (isset($_POST['create'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO admin (name, email, password) VALUES (:name, :email, :password)";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['name' => $name, 'email' => $email, 'password' => $password]);
    header("Location: index.php");
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM admin WHERE admin_id = :admin_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['admin_id' => $id]);
    header("Location: index.php");
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];

    $query = "UPDATE admin SET name = :name, email = :email WHERE admin_id = :admin_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['admin_id' => $id, 'name' => $name, 'email' => $email]);
    header("Location: index.php");
}

// Fetch all records
$query = "SELECT * FROM admin";
$stmt = $pdo->query($query);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid p-3">
    <div class="row">
        <div class="col-md-2">
            <?php include '../navbar.php'; ?>
        </div>
        <div class="col-md-10">
        <h1 class="text-center mb-4">Admin Management</h1>

        <button type="button" class="btn btn-primary mb-4" data-bs-toggle="modal" data-bs-target="#createAdminModal">
            Add New Admin
        </button>

        <div class="modal fade" id="createAdminModal" tabindex="-1" aria-labelledby="createAdminModalLabel" aria-hidden="true">
            <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                <h5 class="modal-title" id="createAdminModalLabel">Add New Admin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <form method="POST" action="">
                    <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" id="name" placeholder="Name" required>
                    </div>
                    <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" id="email" placeholder="Email" required>
                    </div>
                    <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
                    </div>
                    <button type="submit" name="create" class="btn btn-primary">Create</button>
                </form>
                </div>
            </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Admin List</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($result as $row): ?>
                            <tr>
                                <td><?php echo $row['admin_id']; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td>
                                    <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#updateAdminModal<?php echo $row['admin_id']; ?>">
                                        Update
                                    </button>
                                    <a href="?delete=<?php echo $row['admin_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>

                                    <div class="modal fade" id="updateAdminModal<?php echo $row['admin_id']; ?>" tabindex="-1" aria-labelledby="updateAdminModalLabel<?php echo $row['admin_id']; ?>" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="updateAdminModalLabel<?php echo $row['admin_id']; ?>">Update Admin</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form method="POST" action="">
                                                        <input type="hidden" name="id" value="<?php echo $row['admin_id']; ?>">
                                                        <div class="mb-3">
                                                            <label for="name<?php echo $row['admin_id']; ?>" class="form-label">Name</label>
                                                            <input type="text" name="name" value="<?php echo $row['name']; ?>" class="form-control" id="name<?php echo $row['admin_id']; ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="email<?php echo $row['admin_id']; ?>" class="form-label">Email</label>
                                                            <input type="email" name="email" value="<?php echo $row['email']; ?>" class="form-control" id="email<?php echo $row['admin_id']; ?>" required>
                                                        </div>
                                                        <button type="submit" name="update" class="btn btn-primary">Update</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>