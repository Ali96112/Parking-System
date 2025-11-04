<!-- Navbar -->

<nav class="navbar navbar-expand-lg p-4">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="./images/logo-6.png" alt="Logo" style="height:68px; width:auto; object-fit:contain;" class="d-inline-block align-text-top" />
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="book-now.php">Book Now</a></li>
                    <li class="nav-item"><a class="nav-link" href="locations.php">Find Parking</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="#" onclick="alert('Please login or sign up to access this feature.')">Book Now</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" onclick="alert('Please login or sign up to access this feature.')">Locations</a></li>
                <?php endif; ?>

                <li class="nav-item"><a class="nav-link" href="prices.php">Pricing</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
<?php else: ?>
    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
    <li class="nav-item"><a class="nav-link" href="signup.php">Sign up</a></li>
<?php endif; ?>


                <li class="nav-item dropdown">
                    <a class="btn btn-primary text-black dropdown-toggle bg-transparent border-0" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        MORE
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="contact-us.php">Contact Us</a></li>
                        <li><a class="dropdown-item" href="terms.php">Terms</a></li>
                        <li><a class="dropdown-item" href="faq.php">FAQ</a></li>
                        <?php if (isset($_SESSION['user_id'])): ?>
                      <li><a class="dropdown-item" href="book-now.php?step=6">history</a></li>
                        <?php endif; ?>

                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
<!-- End of Navbar -->