
<?php
session_start(); // ALWAYS needed to access $_SESSION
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
        <h1 style="font-size: 64px; font-weight: bold;">CONTACT US</h1>
        <p style="font-size: 24px;">We will be happy to assist you with any questions you may have.</p>
    </div>
</div> 

<div class="container mt-5 mb-5">
        <div class="row justify-content-center align-items-center">
            <div class="col-8 p-0">
                <h2 class="text-center">Get in Touch</h2>
                <p class="text-center">If you have any questions or need assistance, feel free to reach out to us.</p>
                <form action="" method="POST" class="mt-4">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <?php require_once 'partials/footer.php'; ?>
