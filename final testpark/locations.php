<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    echo '<script>
            alert("Please login to access this page.");
            window.location.href = "login.php";
          </script>';
    exit();
}

require_once './config/db.php'; // Include your database connection file

$query = "SELECT * FROM parking_lots";
$locations = $conn->query($query);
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
      <h1 style="font-size: 64px; font-weight: bold;">LOCATIONS</h1>
      <p style="font-size: 24px;">Browse all parking locations that we operate.</p>
    </div>
  </div>
  <div class="container mt-5 mb-5"> <!-- Added mb-5 for margin-bottom -->
    <div class="row mt-4">
      <div class="col-7">
        <input id="search-box" type="text" placeholder="Where are you going?" 
               style="margin: 10px; width: 100%; max-width: 400px; height: 40px; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); font-size: 16px;">

      <div id="map" style="height: 600px; width: 100%;"></div>
      </div>

      <div class="col-md-5" style="height: 600px; overflow-y: auto;">
        <!-- Location Box 1 -->

        <?php
        

        if (!empty($locations) && $locations->num_rows > 0) {
          while ($row = $locations->fetch_assoc()) {
            $locationName = htmlspecialchars($row['name']);
            $phone = '70762555';
            $email = '<a href="mailto:location@website.com" class="text-warning">location@website.com</a></p>';
            $address = 'Beirut, Lebanon';
            $image = 'images/mall-parking.avif';
            $dataTitle = htmlspecialchars($row['name']);
            $collapseId = "workingTime" . str_replace(' ', '', $locationName);

            echo "
            <div class='d-flex mb-4 border-bottom pb-3 location-box' data-title='$dataTitle'>
              <img src='$image' alt='$locationName' class='me-3' style='width: 200px; height: 200px; object-fit: cover;'>
              <div>
              <h5 class='fw-bold'>$locationName</h5>
              <p><strong>Phone:</strong> $phone</p>
              <p><strong>Email:</strong> <a href='mailto:$email' class='text-warning'>$email</a></p>
              <p><strong>Address:</strong> $address</p>
              <a class='btn btn-outline-warning btn-sm mb-1' data-bs-toggle='collapse' href='#$collapseId' role='button' aria-expanded='false' aria-controls='$collapseId'>
                + Working time
              </a><br>
              <div class='collapse mt-2' id='$collapseId'>
                <div class='card card-body p-2'>
                <strong>Working time</strong><br>
                
                Monday: 06:00 – 23:00<br>
                Tuesday: 06:00 – 23:00<br>
                Wednesday: 06:00 – 23:00<br>
                Thursday: 06:00 – 23:00<br>
                Friday: 06:00 – 23:00<br>
                Saturday: 06:00 – 23:00<br>
                Sunday: 06:00 – 23:00<br>
                </div>
              </div>
              <a href='book-now.php' class='btn btn-outline-warning btn-sm'>+ Book now</a>
              </div>
            </div>
            ";
          }
        } else {
          echo "<p>No locations found.</p>";
        }
        ?>
      </div>

    </div>
  </div>

  <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyClXGjO2iMGSUIM078e8S3BJBJeBk6UaIg&libraries=places&callback=initMap" async defer></script>
  <script src="./js/index.js"></script>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  
</body>

<footer style="background-color:rgb(73, 74, 79); color: white; padding: 20px 40px; display: flex; justify-content: space-between; flex-wrap: wrap;">
  <!-- Left section -->
  <div style="max-width: 400x;">
    <h2 style="font-size: 18px; margin-bottom: 10px;">SMARTPARK</h2>
    <p style="color: #e0e0e0; line-height: 1.6; font-size: 18px;">
      Safe, Convenient, and Affordable Parking –<br />
      your car's home away from home!
    </p>
  </div>

  <div>
    <ul style="list-style: none; padding: 0; font-size: 18px;">
      <li style="margin-bottom: 10px;">
        <a href="index.php" style="color: white; text-decoration: none;">Home</a>
      </li>
      <li style="margin-bottom: 10px;">
        <a href="book-now.php" style="color: white; text-decoration: none;">Book now</a>
      </li>
      <li style="margin-bottom: 10px;">
        <a href="locations.php" style="color: white; text-decoration: none;">Locations</a>
      </li>
      <li>
        <a href="terms.php" style="color: white; text-decoration: none;">Terms</a>
      </li>
    </ul>
  </div>
  <!-- Right section -->
  <div>
    <div style="font-size: 18px;">
      <div style="margin-bottom: 12px;">
        <a href="#"><img src="https://cdn-icons-png.flaticon.com/24/733/733547.png" alt="Facebook" style="margin-right: 10px;" /></a>
        <a href="#"><img src="https://cdn-icons-png.flaticon.com/24/145/145807.png" alt="LinkedIn" style="margin-right: 10px;" /></a>
        <a href="#"><img src="https://cdn-icons-png.flaticon.com/24/2111/2111463.png" alt="Instagram" style="margin-right: 10px;" /></a>

      </div>

      <div style="color:rgb(242, 138, 35); margin-bottom: 6px;">
        📞 01462555
      </div>
      <div style="color:rgb(242, 138, 35); margin-bottom: 6px;">
        ✉️ contact@carparking.com
      </div>
      <div style="color:rgb(242, 138, 35);">
        💬 70762555
      </div>
    </div>
</footer>

<script>
  function getLocation() {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(showPosition, showError);
    } else {
      document.getElementById("output").textContent = "Geolocation is not supported by this browser.";
    }
  }

  function showPosition(position) {
    const {
      latitude,
      longitude
    } = position.coords;
    document.getElementById("output").textContent = `Latitude: ${latitude}, Longitude: ${longitude}`;
  }

  function showError(error) {
    switch (error.code) {
      case error.PERMISSION_DENIED:
        alert("User denied the request for Geolocation.");
        break;
      case error.POSITION_UNAVAILABLE:
        alert("Location information is unavailable.");
        break;
      case error.TIMEOUT:
        alert("The request to get user location timed out.");
        break;
      case error.UNKNOWN_ERROR:
        alert("An unknown error occurred.");
        break;
    }
  }
</script>




