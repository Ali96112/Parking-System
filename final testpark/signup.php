<?php
session_start();
include("config/db.php");

if (isset($_POST['submit'])) {
    $username = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $cpassword = mysqli_real_escape_string($conn, $_POST['cpassword']);

    $sql = "SELECT * FROM users WHERE name='$username'";
    $result = mysqli_query($conn, $sql);        
    $count_user = mysqli_num_rows($result);  

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);        
    $count_email = mysqli_num_rows($result);  

    if ($count_user == 0 && $count_email == 0) {  
        if ($password == $cpassword) {
            // ✅ HASH the password before saving
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users(name, email, phone, password) 
                    VALUES('$username', '$email', '$phone', '$hashed_password')";

            $result = mysqli_query($conn, $sql);

            if ($result) {
                // Optionally auto-login after signup
                $_SESSION['user_id'] = mysqli_insert_id($conn);
                $_SESSION['user_name'] = $username;

                header("Location: index.php");
                exit();
            } else {
                echo '<script>alert("Error saving user."); window.location.href = "signup.php";</script>';
            }
        } else {
            echo '<script>alert("Passwords do not match"); window.location.href = "signup.php";</script>';
        }      
    } else {  
        if ($count_user > 0) {
            echo '<script>alert("Username already exists!"); window.location.href = "signup.php";</script>';
        }
        if ($count_email > 0) {
            echo '<script>alert("Email already exists!"); window.location.href = "signup.php";</script>';
        }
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
        <h1 style="font-size: 64px; font-weight: bold;">REGISTER</h1>
        <p style="font-size: 24px;">Create an account to make bookings faster and have access to all your reservations.</p>
    </div>
</div>

    <div class="row mt-5 d-flex align-items-center justify-content-center m-auto">
        <div class="col-6">
            <div class="login-box">
                <form action="signup.php" method="POST">
                    <div class="mb-2">
                        <label for="name" class="form-label">User Name</label>
                        <input type="text" name="name" class="form-control input-email" id="name" required>
                    </div>
                    
                    <div class="mb-2">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="number" name="phone" class="form-control input-email" id="phone" required>
                    </div>

                    <div class="mb-2">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control input-email" id="email" required>
                    </div>

                    <div class="mb-2">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control input-password" id="password" required>
                    </div>

                   <div class="mb-2">
                        <label for="password" class="form-label">Retype Password</label>
                        <input type="password" name="cpassword" class="form-control input-password" id="cpassword" required>
                    </div>      
                   <!-- <button type="submit" class="btn btn-primary w-100"value="signup">Sign up</button>   -->
                    <input type="submit" id="btn" value="signup"class="btn btn-primary w-100" name = "submit"/>
                </form>
            </div>
        </div>
    </div>

    <div class="mt-5"></div> <!-- Added free space between the signup and the footer -->

        </div>
    </div>

  



    <?php require_once 'partials/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>