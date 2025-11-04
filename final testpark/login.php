<?php
session_start();
include("config/db.php");

if (isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];


    // Check if user is an agent from the agent table
    $agent_stmt = $conn->prepare("SELECT * FROM agent WHERE email = ?");
    $agent_stmt->bind_param("s", $email);
    $agent_stmt->execute();
    $agent_result = $agent_stmt->get_result();
    $agent_row = $agent_result->fetch_assoc();

    if ($agent_row && $agent_row['id'] && password_verify($password, $agent_row['password'])) {
        $_SESSION['agent_logged_in'] = true;
        $_SESSION['agent_id'] = $agent_row['id'];
        $_SESSION['agent_name'] = $agent_row['name'];
        header("Location: agent-dashboard.php");
        exit();
    }

    // Otherwise check normal user login
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row && password_verify($password, $row['password'])) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_name'] = $row['name'];
        header("Location: book-now.php");
        exit();
    } else {
        echo '<script>
            alert("Login failed. Email or password incorrect.");
            window.location.href = "login.php";
        </script>';
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<?php require_once 'partials/head.php'; ?>

<body>


    <?php require_once 'partials/navbar.php'; ?>

   <!-- Hero Section -->
<div class="row mt-5 position-relative m-0">
    <img class="w-100 p-0" src="./images/sign-in.webp" alt="">
    <div class="overlay"></div>
    <div class="text-overlay" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; text-align: center;">
        <h1 style="font-size: 64px; font-weight: bold;">LOGIN</h1>
        <p style="font-size: 24px;">Log in your account to view and manage reservations.</p>
    </div>
</div>
    <div class="row mt-5 d-flex align-items-center justify-content-center m-auto">
        <div class="col-6">
            <div class="login-box">
                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control input-email" id="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control input-password" id="password" required>
                    </div>

                   
                    <input type="submit" id="btn" value="login" name ="submit"class="btn btn-primary w-100"/>
</form>

                <p class="text-center mt-3">
                    <a href="signup.php">Don't have an account? Register</a>
                </p>
            </div>
        </div>
    </div>
   




    <?php require_once 'partials/footer.php'; ?>

  <!--  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>  -->
</body>

</html>