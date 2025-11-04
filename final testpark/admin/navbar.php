<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Navbar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<?php include 'auth.php'; ?>
<?php $href = "http://localhost/TEST_PARK/admin" ?>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="bg-light border-end vh-100" style="width: 250px;">
            <div class="p-3">
                <h4>Admin Panel</h4>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?php echo $href ?>/dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $href ?>/users">Users</a>
                     </li>
                       <a class="nav-link" href="<?php echo $href ?>/sensors/sensor-status.php">
                   <i class="fas fa-microchip"></i> Sensor Status
                                             </a>



                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $href ?>/bookings">Bookings</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $href ?>/parking_lots">Parking Lots</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $href ?>/parking-slots">Parking Slots</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $href ?>/transactions">Transactions</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $href ?>/admin">Admin</a>
                    </li>


                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $href ?>/agent">Parking Agents</a>
                    </li>


                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $href ?>/logout.php">Logout</a>
                    </li>
               
                </ul>
            </div>
        </nav>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>