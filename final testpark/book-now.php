<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    echo '<script>
            alert("Please login to access this page.");
            window.location.href = "login.php";
          </script>';
    exit();
}

include("config/db.php");
if (isset($_POST['submit']) && !empty($_POST['name'])) {
    // 1. Get form inputs first (before using them!)
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $license = mysqli_real_escape_string($conn, $_POST['license']);
    $entry_date = mysqli_real_escape_string($conn, $_POST['from_date']);
    $entry_time = mysqli_real_escape_string($conn, $_POST['entry_time']);
    $exit_date  = mysqli_real_escape_string($conn, $_POST['to_date']);
    $exit_time  = mysqli_real_escape_string($conn, $_POST['exit_time']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $amount = mysqli_real_escape_string($conn, $_POST['total_price']);

    // 2. Combine date/time into full datetime
    $entry_datetime = date('Y-m-d H:i:s', strtotime("$entry_date $entry_time"));
    $exit_datetime = date('Y-m-d H:i:s', strtotime("$exit_date $exit_time"));

    // 3. Fetch total slots for this location
    $slots_query = "SELECT total_slots FROM parking_lots WHERE name = '$location'";
    $slots_result = mysqli_query($conn, $slots_query);
    $slots_data = mysqli_fetch_assoc($slots_result);
    $total_slots = $slots_data['total_slots'] ?? 0;

    // 4. Count current overlapping bookings at this location
    $count_query = "
        SELECT COUNT(*) AS active_bookings
        FROM booking
        WHERE location = '$location'
          AND (
            (start_time <= '$exit_datetime' AND end_time >= '$entry_datetime')
          )
    ";
    $count_result = mysqli_query($conn, $count_query);
    $count_data = mysqli_fetch_assoc($count_result);
    $active_bookings = $count_data['active_bookings'] ?? 0;

    // 5. Stop if parking is full
    if ($active_bookings >= $total_slots) {
        echo '<script>alert("Sorry, this parking location is full at the selected time."); window.history.back();</script>';
        exit();
    }
// 🟡 Extra check for Hamra location (ID = 10)
if ($location === 'Hamra') {
    $sensorCheck = mysqli_query($conn, "
        SELECT distance_cm 
        FROM sensor_data 
        WHERE location_id = 10 
        ORDER BY recorded_at DESC 
        LIMIT 1
    ");

    if ($sensorCheck && $row = mysqli_fetch_assoc($sensorCheck)) {
        $distance = floatval($row['distance_cm']);
        if ($distance > 0) {
            echo '<script>alert("Hamra is currently full. Please try another location."); window.history.back();</script>';
            exit();
        }
    } else {
        echo '<script>alert("Live sensor data for Hamra is unavailable. Cannot proceed."); window.history.back();</script>';
        exit();
    }
}

    // 6. Proceed with booking
    $from_datetime = "$entry_date $entry_time";
    $to_datetime = "$exit_date $exit_time";
    $ref_code = 'REF' . rand(100000, 999999);
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO booking (user_id, name, email, phone, license, start_time, end_time, reference_code, payment_method, location)
            VALUES ('$user_id', '$name', '$email', '$phone', '$license', '$from_datetime', '$to_datetime', '$ref_code', '$payment_method', '$location')";

    if (mysqli_query($conn, $sql)) {
        $booking_id = mysqli_insert_id($conn);
        $insertTransaction = "INSERT INTO transactions (user_id, booking_id, amount, payment_method)
                              VALUES ('$user_id', '$booking_id', '$amount', '$payment_method')";
        mysqli_query($conn, $insertTransaction);

        echo "<script>window.location.href = 'book-now.php?success=1&step=5&ref=" . $ref_code . "';</script>";
        exit();
    } else {
        echo "<div style='padding:20px;background:#ffe0e0;color:#a00;border:1px solid #f00;'>
                <strong>Booking Error:</strong><br>" . mysqli_error($conn) . "
                <br><strong>SQL:</strong><br>" . $sql . "
              </div>";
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
        <h1 style="font-size: 64px; font-weight: bold;">MAKE A RESERVATION</h1>
        <p style="font-size: 24px;">Book a parking space!</p>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">



<?php
if (isset($_GET['step']) && $_GET['step'] == 6) {
    echo "<script>window.onload = function() { showStep6(); };</script>";
}
?>



<!-- start of p:0 -->
<div id="content">
 <div class="container mt-5">
  <div class="row g-3 align-items-end">
    <div class="col-md-9">
    
      <label class="form-label">Location</label>
      <div class="input-group">
        <span class="input-group-text" style="background-color: rgb(13, 110, 253); color: white;">
          <i class="bi bi-geo-alt"></i>
        </span>
        <select class="form-select p-3" id="dropdown" required>
          <option selected>- - - - - -</option>
          <?php
          $query = "SELECT id, name FROM parking_lots"; 
          $result = mysqli_query($conn, $query);
          if ($result && mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
          echo '<option value="' . htmlspecialchars($row['id']) . '">' . htmlspecialchars($row['name']) . '</option>';
          }
          }
          ?>
        </select>
        
      </div>
      
    </div>
    <div class="col-md-3">
      <label class="form-label invisible">View Map</label>
      <button type="button" class="btn text-white w-100 p-3" onclick="window.location.href='locations.php';" style="background-color: rgb(13, 110, 253);">
        View Map
      </button>
    </div>
  </div>
 
<script>
function checkAvailabilityAdvanced() {
  const location = document.getElementById('dropdown').value;
  const fromDate = document.getElementById('entryDate').value;
  const fromTime = document.getElementById('entryTime').value;
  const toDate = document.getElementById('exitDate').value;
  const toTime = document.getElementById('exitTime').value;

  if (!location || location === "- - - - - -" || !fromDate || !fromTime || !toDate || !toTime) {
    alert("Please select location, entry and exit date/time.");
    return;
  }

  const from = `${fromDate}T${fromTime}`;
  const to = `${toDate}T${toTime}`;
  window.location.href = `availability.php?location=${location}&from=${encodeURIComponent(from)}&to=${encodeURIComponent(to)}`;
}
</script>


  <!-- DATES + TIMES -->
  <div class="row g-3 align-items-end mt-4">
    <div class="col-md-2">
      <label class="form-label">Entry Date</label>
      <div class="input-group">
        <span class="input-group-text" style="background-color: rgb(13, 110, 253); color: white;">
          <i class="bi bi-calendar"></i>
        </span>
        <input type="date" class="form-control p-3"id="entryDate" required >
      </div>
    </div>
    <div class="col-md-2">
      <label class="form-label">Entry Time</label>
      <div class="input-group">
        <span class="input-group-text" style="background-color: rgb(13, 110, 253); color: white;">
          <i class="bi bi-clock"></i>
        </span>
        <input type="time" class="form-control p-3"id="entryTime"required >
      </div>
    </div>
    <div class="col-md-2">
      <label class="form-label">Exit Date</label>
      <div class="input-group">
        <span class="input-group-text" style="background-color: rgb(13, 110, 253); color: white;">
          <i class="bi bi-calendar"></i>
        </span>
        <input type="date" class="form-control p-3"id="exitDate" required>
      </div>
    </div>
    <div class="col-md-2">
      <label class="form-label">Exit Time</label>
      <div class="input-group">
        <span class="input-group-text" style="background-color: rgb(13, 110, 253); color: white;">
          <i class="bi bi-clock"></i>
        </span>
        <input type="time" class="form-control p-3"id="exitTime"required >
      </div>
    </div>

    <!-- Buttons Side-by-Side -->
    <div class="col-md-4 d-flex justify-content-end btn text-white w-20 p-1 gap-3">
      <button onclick="checkParkingAvailability()" class="btn btn-dark w-100 p-3" style="background-color: rgb(13, 110, 253); border: none;">
        Choose Your Space
      </button>
      <button type="button" onclick="checkAvailabilityAdvanced()" class="btn btn-dark w-100 p-3" style="background-color: rgb(13, 110, 253); border: none;">
        Check Availability
      </button>
    </div>


<script>
function checkParkingAvailability() {
  const location = document.getElementById('dropdown').value;
  const entryDate = document.getElementById('entryDate').value;
  const entryTime = document.getElementById('entryTime').value;
  const exitDate  = document.getElementById('exitDate').value;
  const exitTime  = document.getElementById('exitTime').value;

  if (!location || location === "- - - - - -") {
    alert("Please select a location first.");
    return;
  }

  if (!entryDate || !entryTime || !exitDate || !exitTime) {
    alert("Please enter entry and exit date/time.");
    return;
  }

  const from = `${entryDate} ${entryTime}`;
  const to   = `${exitDate} ${exitTime}`;

  fetch(`check-availability.php?location_id=${encodeURIComponent(location)}&from=${encodeURIComponent(from)}&to=${encodeURIComponent(to)}`)
    .then(response => response.json())
    .then(data => {
      if (data.isFull) {
        alert("Sorry, the parking lot is full for the selected time range.");
      } else {
        validateStep0AndProceed();
      }
    })
    .catch(error => {
      console.error("Error checking parking availability:", error);
      alert("An error occurred while checking parking availability.");
    });
}


</script>


           
        </div>
    </div>
 </div>
</div>
  <!-- finish of p:0 ----->     

  <!--start P:1-->
<div id="step1" style="display:none;">
 <div class="pjCpContainer" data-index="0">

 <!-- Main content container with padding -->
 <div class="container pt-4 pb-4">

    <!-- Inner container with padding top/bottom -->
    <div class="pt-2 pb-2">
    
        <!-- Card container for breadcrumb and progress bar -->
        <div class="card rounded-0 mb-4">
        
            <!-- Breadcrumb navigation showing steps of the booking process -->
            <nav aria-label="breadcrumb" class="w-100">
                <ol class="breadcrumb breadcrumb-main mb-0">
                
                    <!-- Step 1: When and Where (clickable, already passed) -->
                    <li class="breadcrumb-item py-2 px-3 pjCrBtnPassed">
                        <a href="javascript:void(0);" rel="1" data-space_id="0" data-offer_id="0" class="d-flex align-items-center gap-2 crBreadcrumbsEl pjCrBtn">
                            <i class="bi bi-calendar3 d-flex"></i> <!-- Calendar icon -->
                            <span class="breadcrumb-item-text">
                                <span class="wc-editable" data-pk="front_menu_1_of_5_label" data-type="text">When and Where</span>
                            </span>
                        </a>
                    </li>

                    <!-- Step 2: Choose a space (active/current) -->
                    <li class="breadcrumb-item py-2 px-3 active">
                        <span class="d-flex align-items-center gap-2">
                            <i class="bi bi-search d-flex"></i> <!-- Search icon -->
                            <span class="breadcrumb-item-text">
                                <span class="wc-editable" data-pk="front_menu_2_of_5_label" data-type="text">Choose a space</span>
                            </span>
                        </span>
                    </li>
                    <!-- Step 3: Select Extras (disabled) -->
                    <li class="breadcrumb-item py-2 px-3 breadcrumb-item-disabled" aria-current="page">
                        <span class="d-flex align-items-center gap-2">
                            <i class="bi bi-plus-circle-dotted d-flex"></i> <!-- Plus icon -->
                            <span class="breadcrumb-item-text">
                                <span class="wc-editable" data-pk="front_menu_3_of_5_label" data-type="text">Select Extras</span>
                            </span>
                        </span>
                    </li>

                    <!-- Step 4: Checkout (disabled) -->
                    <li class="breadcrumb-item py-2 px-3 breadcrumb-item-disabled" aria-current="page">
                        <span class="d-flex align-items-center gap-2">
                            <i class="bi bi-shield-check d-flex"></i> <!-- Shield check icon -->
                            <span class="breadcrumb-item-text">
                                <span class="wc-editable" data-pk="front_menu_4_of_5_label" data-type="text">Checkout</span>
                            </span>
                        </span>
                    </li>

                    <!-- Step 5: Finish (disabled) -->
                    <li class="breadcrumb-item py-2 px-3 breadcrumb-item-disabled" aria-current="page">
                        <span class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill d-flex"></i> <!-- Check circle icon -->
                            <span class="breadcrumb-item-text">
                                <span class="wc-editable" data-pk="front_menu_5_of_5_label" data-type="text">Finish</span>
                            </span>
                        </span>
                    </li>
                </ol>
            </nav>
            <!-- Progress bar showing user is 33% through the booking process -->
            <div class="progress w-100 rounded-0" role="progressbar" aria-label="Default striped example" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100" style="height: 5px;">
                <div class="progress-bar progress-bar-striped bg-primary progress-bar-animated" style="width: 33%"></div>
            </div>
        </div>
    </div>
     <!-- Main row: left (summary) and right (parking options) -->
    <div class="row">

        <!-- Left column: Parking details summary -->
        <div class="col-xl-3 col-lg-4">
            <div class="card mb-3 cms-e-section">
            
                <!-- Card header with title -->
                <div class="card-header">
                    <div class="h6 mb-0 pt-2 pb-2">
                        <span class="wc-editable" data-pk="ws_car_par_detail" data-type="text">Car Park details</span>
                    </div>
                </div>
                 <!-- List of details: location, image, duration, from/to -->
                 <ul class="list-group list-group-flush mb-0">
                
                <!-- Location -->
                <li class="list-group-item d-flex justify-content-between lh-sm p-3">
                    <div class="opacity-90">
                        <span class="wc-editable" data-pk="ws_location" data-type="text">Location</span>:
                    </div>
                  <strong>
                        <span class="productDescription wc-editable wc-editable-default" data-model="pjCarParkingLocation" 
                        data-field="name" data-foreign_id="5" data-type="text" id="locStep1">
                        
                         </span>
                     </strong>

                    
                </li>
                

                    

                    <!-- From date/time -->
                    <li class="list-group-item d-flex justify-content-between lh-sm p-3">
                        <div class="opacity-90">
                            <span class="wc-editable" data-pk="ws_from" data-type="text">From</span>:
                        </div><strong>
                        <div class="text-end"id="entryStep1">
                            <br>
                            
                        </div></strong>
                    </li>

                    <!-- To date/time -->
                    <li class="list-group-item d-flex justify-content-between lh-sm p-3">
                        <div class="opacity-90">
                            <span class="wc-editable" data-pk="ws_to" data-type="text">To</span>:
                        </div><strong>
                        <div class="text-end"id="exitStep1">
                    </li>
                </ul>
            </div></strong>
        </div>
        <!-- Right column: List of parking space options -->
        <div class="col-xl-9 col-lg-8">
            <div class="cms-e-section mb-4">

                <!-- First option: Outdoor Parking -->
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-9">
                                <h3 class="h4">
                                    <span class="wc-editable wc-editable-default" data-model="pjCarParkingSpace" data-field="name" data-foreign_id="9" data-type="text">Outdoor Parking</span>
                                </h3>

                                <!-- Parking description -->
                                <div class="cl-paragraph">
                                    <span class="productDescription wc-editable wc-editable-default" data-model="pjCarParkingSpace" data-field="description" data-foreign_id="9" data-type="text">
                                        <p>Ideal for short stays. Located in an open-air, secured area near the main terminal. 
                                        24/7 surveillance with easy access for large vehicles.</p>
                                    </span>
                                </div>

                                <!-- Features -->
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="d-flex gap-2 align-items-center">
                                            <i class="bi bi-hand-index-thumb-fill d-flex"></i>
                                            <span class="opacity-90">Hand in car keys</span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="d-flex gap-2 align-items-center">
                                        <!--    <i class="bi bi-lightning-charge-fill d-flex"></i> -->
                                     <!--       <span class="opacity-90">Electric car charging</span>  --->
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Price and booking -->
                            <div class="col-lg-3">
                                <div class="d-flex gap-2 mb-3 border-bottom pb-3">
                                    <div class="cl-link h5 m-0">
                                        <strong>$2.00</strong>
                                    </div>
                                    <p class="m-0"> per hour</p>
                                </div>
                                <input type="radio" name="parkingType" value="Outdoor" id="parkingOutdoor" hidden checked>

                                
                                
                                <input onclick="selectParking('Outdoor')" type="submit" name="booking"class="btn btn-primary w-100 pjCpbBtn pjCpbBtnPrimary pjCpbBtnBookNow hvr-forward"" 
                                    value="Book Now" class="button""style="background-color: rgb(13, 110, 253);
                                     border: none;">
                            </div>
                        </div>
                    </div>
                </div>
                

                <!-- Second option: Indoor Parking -->
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-9">
                                <h3 class="h4">
                                    <span class="wc-editable wc-editable-default" data-model="pjCarParkingSpace" data-field="name" data-foreign_id="10" data-type="text">Indoor Parking</span>
                                </h3>
                                <input type="radio" name="parkingType" value="Indoor" id="parkingIndoor" hidden>

                                <!-- Description -->
                                <div class="cl-paragraph">
                                    <span class="productDescription wc-editable wc-editable-default" data-model="pjCarParkingSpace" data-field="description" data-foreign_id="10" data-type="text">
                                        <p>Perfect for long stays. Covered, climate-protected parking inside a secure facility. 
                                        Advanced access control and round-the-clock monitoring.</p>
                                    </span>
                                </div>

                                <!-- Features -->
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="d-flex gap-2 align-items-center">
                                            <i class="bi bi-key-fill d-flex"></i>
                                            <span class="opacity-90">Keep car keys</span>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="d-flex gap-2 align-items-center">
                                         <!--   <i class="bi bi-lightning-charge-fill d-flex"></i> -->
                                        <!--    <span class="opacity-90">Electric car charging</span> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Price and booking -->
                            <div class="col-lg-3">
                                <div class="d-flex gap-2 mb-3 border-bottom pb-3">
                                    <div class="cl-link h5 m-0">
                                        <strong>$ 3.50</strong>
                                    </div>
                                    <p class="m-0"> per hour</p>
                                </div>                  
                                <input onclick="selectParking('Indoor')" type="submit" name="booking"class="btn btn-primary w-100 pjCpbBtn pjCpbBtnPrimary pjCpbBtnBookNow hvr-forward"" 
                                    value="Book Now" class="button""style="background-color: rgb(13, 110, 253);
                                     border: none;">
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- end cms-e-section -->
        </div> <!-- end col right -->
    </div> <!-- end row -->
    <div class="d-flex justify-content-start mt-4 ms-2">
  <button class="btn btn-secondary btn-md" onclick="goBackToStep0()">
    ← Back
  </button>
 </div>
 </div> <!-- end container -->



 </div> <!-- end pjCpContainer --> 
 </div>
<!-- finish P;1-->

 <!--start P:2-->
<div id="step2" style="display:none;">
 <div class="pjCpContainer" data-index="0">
  <div class="container pt-4 pb-4">
    <!-- Card for Breadcrumb navigation and progress bar -->
    <div class="pt-2 pb-2">
      <div class="card rounded-0 mb-4">
        <!-- Breadcrumb navigation for car parking process -->
        <nav aria-label="breadcrumb" class="w-100">
          <ol class="breadcrumb breadcrumb-main mb-0">
            <!-- Step 1 - When and Where -->
            <li class="breadcrumb-item py-2 px-3 pjCrBtnPassed">
              <a href="javascript:void(0);" rel="1" data-space_id="0" data-offer_id="0" class="d-flex align-items-center gap-2 crBreadcrumbsEl pjCrBtn">
                <i class="bi bi-calendar3 d-flex"></i>
                <span class="breadcrumb-item-text">
                  <span class="wc-editable" data-pk="front_menu_1_of_5_label" data-type="text">When and Where</span>
                </span>
              </a>
            </li>
            <!-- Step 2 - Choose a space -->
            <li class="breadcrumb-item py-2 px-3 pjCrBtnPassed">
              <a href="javascript:void(0);" rel="2" data-space_id="0" data-offer_id="0" class="crBreadcrumbsEl pjCrBtn">
                <span class="d-flex align-items-center gap-2">
                  <i class="bi bi-search d-flex"></i>
                  <span class="breadcrumb-item-text">
                    <span class="wc-editable" data-pk="front_menu_2_of_5_label" data-type="text">Choose a space</span>
                  </span>
                </span>
              </a>
            </li>
            <!-- Step 3 - Select Extras (Current step) -->
            <li class="breadcrumb-item py-2 px-3 active" aria-current="page">
              <span class="d-flex align-items-center gap-2">
                <i class="bi bi-plus-circle-dotted d-flex"></i>
                <span class="breadcrumb-item-text">
                  <span class="wc-editable" data-pk="front_menu_3_of_5_label" data-type="text">Select Extras</span>
                </span>
              </span>
            </li>
            <!-- Step 4 - Checkout (disabled) -->
            <li class="breadcrumb-item py-2 px-3 breadcrumb-item-disabled" aria-current="page">
              <span class="d-flex align-items-center gap-2">
                <i class="bi bi-shield-check d-flex"></i>
                <span class="breadcrumb-item-text">
                  <span class="wc-editable" data-pk="front_menu_4_of_5_label" data-type="text">Checkout</span>
                </span>
              </span>
            </li>
            <!-- Step 5 - Finish (disabled) -->
            <li class="breadcrumb-item py-2 px-3 breadcrumb-item-disabled" aria-current="page">
              <span class="d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill d-flex"></i>
                <span class="breadcrumb-item-text">
                  <span class="wc-editable" data-pk="front_menu_5_of_5_label" data-type="text">Finish</span>
                </span>
              </span>
            </li>
          </ol>
        </nav>

        <!-- Progress bar showing current step 46 -->
        <div class="progress w-100 rounded-0" role="progressbar" aria-label="Default striped example" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100" style="height: 5px;">
          <div class="progress-bar progress-bar-striped bg-primary progress-bar-animated" style="width: 46%"></div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="row">
      <!-- Car park details section on the left -->
      <div class="col-xl-3 col-lg-4">
        <div class="card mb-3 cms-e-section">
          <div class="card-header">
            <div class="h6 mb-0 pt-2 pb-2">
              <span class="wc-editable" data-pk="ws_car_par_detail" data-type="text">Car Park details</span>
            </div>
          </div>

          <ul class="list-group list-group-flush mb-0">
            <!-- Location -->
            <li class="list-group-item d-flex justify-content-between lh-sm p-3">
              <div class="opacity-90"><span class="wc-editable" data-pk="ws_location" data-type="text">Location</span>:</div>
              <strong>
                <span class="productDescription wc-editable wc-editable-default" data-model="pjCarParkingLocation"
                 data-field="name" data-foreign_id="4" data-type="text"id="locStep2"></span>
              </strong>
            </li>
            
            

           

            <!-- From date -->
            <li class="list-group-item d-flex justify-content-between lh-sm p-3">
              <div class="opacity-90"><span class="wc-editable" data-pk="ws_from" data-type="text">From</span>:</div>
              <div class="text-end"id="entryStep2">
                
                <br>
                
              </div>
            </li>

            <!-- To date -->
            <li class="list-group-item d-flex justify-content-between lh-sm p-3">
              <div class="opacity-90"><span class="wc-editable" data-pk="ws_to" data-type="text">To</span>:</div>
              <div class="text-end"id="exitStep2">
            </li>

            
            


            <!-- Extras -->
            <li class="list-group-item d-flex justify-content-between lh-sm p-3 gap-3"id="extrasSummary">
              <div class="opacity-90"><span class="wc-editable" data-pk="front_extras" data-type="text">Extras</span>:</div>
              <div class="text-end">
              <span class="text-muted">No extras selected</span>
              </div>
            </li>
          </ul>
        </div>
      </div>

      <!-- Extra selection section on the right -->
      <div class="col-xl-9 col-lg-8">
        <div class="form">
          <div class="card mb-3">
            <div class="card-header">
              <div class="h6 mb-0 pt-2 pb-2">
                <span class="wc-editable" data-pk="ws_choose_extras" data-type="text">Choose extras</span>
              </div>
            </div>

           
           
              <!-- extra 1-->
              <div class="cl-group-box row m-0 mb-3 p-0 pt-2 pb-2 cms-e-section">
    <div class="col-xl-2 col-lg-2 col-md-2">
        <img src="https://trials.vevs.website/web-demo/3/car-parking-website/app/web/upload/medium/33-859.jpg" class="img-fluid" alt="Car wash - exterior">
    </div>

    <div class="col-xl-5 col-lg-5 col-md-4 d-flex align-items-center">
        <div class="w-100">
            <h3 class="h4 mb-0">
                <span class="wc-editable wc-editable-default" data-model="pjCarParkingExtra" data-field="name" data-foreign_id="9" data-type="text">Car wash - exterior</span>
            </h3>
            <span class="h5 opacity-80"> $ 15.00 </span>
            <span class="opacity-70">per reservation</span>
            <div class="opacity-70 d-flex flex-wrap">
                <div class="me-3"><span class="bi bi-check"></span> Hand Wash &amp; Dry</div>
                <div class="me-3"><span class="bi bi-check"></span> Wheels Hand Cleaned &amp; Power Washed</div>
                <div class="me-3"><span class="bi bi-check"></span> Exterior Windows Cleaned</div>
                <div class="me-3"><span class="bi bi-check"></span> All Door &amp; Trunk Jambs Drie</div>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-lg-3 col-md-3 text-center d-flex align-items-center">
        <div class="h3 text-center crExtraPrice w-100">
        </div>
    </div>

    <div class="col-xl-3 col-lg-2 col-md-3">
        <div class="d-flex align-items-center h-100">
            <div class="w-100">
                <div class="row justify-content-end">
                    <div class="col-xl-4">
                    </div>
                    <div class="col-xl-8">
                    <input type="checkbox" id="washExterior" hidden>
                        <button type="button" id="toggleButton" onclick="toggleAction()" class="btn btn-secondary w-100 pjCpbBtnAddExtra" data-id="9">
                            <span class="spinner-border-holder">
                                <span  role="status" aria-hidden="true"></span>
                            </span>
                            <span class="btn-loading-label">
                                <i class="bi bi-plus-circle" aria-hidden="true"></i>
                                <span class="wc-editable" data-pk="front_btn_add" data-type="action">Add</span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
 </div>
 <!--- extra 4-->>>>
 <div class="cl-group-box row m-0 mb-3 p-0 pt-2 pb-2 cms-e-section">
    <div class="col-xl-2 col-lg-2 col-md-2">
        <img src="https://trials.vevs.website/web-demo/3/car-parking-website/app/web/upload/medium/34-860.jpg" class="img-fluid" alt="Car wash - the elite">
    </div>

    <div class="col-xl-5 col-lg-5 col-md-4 d-flex align-items-center">
        <div class="w-100">
            <h3 class="h4 mb-0">
                <span class="wc-editable wc-editable-default" data-model="pjCarParkingExtra" data-field="name" data-foreign_id="10" data-type="text">Car wash - the elite</span>
            </h3>

            <span class="h5 opacity-80"> $ 20.00 </span>
            <span class="opacity-70">per reservation</span>

            <div class="opacity-70 d-flex flex-wrap">
                <div class="me-3"><span class="bi bi-check"></span> Hand Wash &amp; Dry</div>
                <div class="me-3"><span class="bi bi-check"></span> Wheels Hand Cleaned &amp; Power Washed</div>
                <div class="me-3"><span class="bi bi-check"></span> Exterior/Interior Windows Cleaned</div>
                <div class="me-3"><span class="bi bi-check"></span> All Door &amp; Trunk Jambs Dried</div>
                <div class="me-3"><span class="bi bi-check"></span> Inside Vacuumed, Including Trunk</div>
                <div class="me-3"><span class="bi bi-check"></span> Floor Mats Vacuumed</div>
                <div class="me-3"><span class="bi bi-check"></span> Dash, Console &amp; Door Panels Wiped Down</div>
                <div class="me-3"><span class="bi bi-check"></span> Undercarriage Cleaning Blast</div>
                <div class="me-3"><span class="bi bi-check"></span> Fragrance</div>
            </div>
        </div>
    </div>

    <div class="col-xl-2 col-lg-3 col-md-3 text-center d-flex align-items-center">
        <div class="h3 text-center crExtraPrice w-100">
        </div>
    </div>

    <div class="col-xl-3 col-lg-2 col-md-3">
        <div class="d-flex align-items-center h-100">
            <div class="w-100">
                <div class="row justify-content-end">
                    <div class="col-xl-4">
                    </div>

                    <div class="col-xl-8">
                    <input type="checkbox" id="washElite" hidden>

                        <button type="button"id="toggleButton2" onclick="toggleAction2()" class="btn btn-secondary w-100 pjCpbBtnAddExtra" data-id="10">
                            <span class="spinner-border-holder">
                                <span  role="status" aria-hidden="true"></span>
                            </span>

                            <span class="btn-loading-label"> 
                                <i class="bi bi-plus-circle" aria-hidden="true"></i>
                                <span class="wc-editable" data-pk="front_btn_add" data-type="action">Add</span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
 </div>


              <!-- Form submission button -->
              

              <div class="pt-3 pb-3 text-center">
                <button type="submit"onclick="showStep3()" class="btn btn-primary btn-lg">Proceed to Checkout</button>
              </div>
            </div>
          </div>
        </div>
      </div> 
      <div class="d-flex justify-content-start mt-4 ms-2">
  <button class="btn btn-secondary btn-md" onclick="goBackToStep1()">
    ← Back
  </button>
 </div> 
    </div> 
    

  </div> 
 </div>


</div>
<!-- finish P;2-->
 
<!--start P:3-->
<div id="step3" style="display:none;">

 <div class="pjCpContainer" data-index="0"><div class="container pt-4 pb-4">
	<div class="row">
		<div class="pt-2 pb-2">
	<div class="card rounded-0 mb-4">
		<nav aria-label="breadcrumb" class="w-100">
		  <ol class="breadcrumb breadcrumb-main mb-0">
		    <li class="breadcrumb-item py-2 px-3 pjCrBtnPassed">
		    	<a href="javascript:void(0);" rel="1" data-space_id="0" data-offer_id="0" class="d-flex align-items-center gap-2 crBreadcrumbsEl pjCrBtn">
					<i class="bi bi-calendar3 d-flex"></i> <span class="breadcrumb-item-text"><span class="wc-editable" data-pk="front_menu_1_of_5_label" data-type="text">When and Where</span></span>
				</a>
			</li>
		    <li class="breadcrumb-item py-2 px-3 pjCrBtnPassed">
		    	    				<a href="javascript:void(0);" rel="2" data-space_id="0" data-offer_id="0" class="crBreadcrumbsEl pjCrBtn"><span class="d-flex align-items-center gap-2"><i class="bi bi-search d-flex"></i> <span class="breadcrumb-item-text"><span class="wc-editable" data-pk="front_menu_2_of_5_label" data-type="text">Choose a space</span></span></span></a>
    				    		</li>
    		    		    <li class="breadcrumb-item py-2 px-3 pjCrBtnPassed" aria-current="page">
    		    	        		    	<a href="javascript:void(0);" rel="3" data-space_id="7" data-offer_id="2" class="crBreadcrumbsEl pjCrBtn"><span class="d-flex align-items-center gap-2"><i class="bi bi-plus-circle-dotted d-flex"></i> <span class="breadcrumb-item-text"><span class="wc-editable" data-pk="front_menu_3_of_5_label" data-type="text">Select Extras</span></span></span></a>
        		    	        		</li>
    
    		    <li class="breadcrumb-item py-2 px-3 active" aria-current="page">
    		    	        		    	<span class="d-flex align-items-center gap-2"><i class="bi bi-shield-check d-flex"></i> <span class="breadcrumb-item-text"><span class="wc-editable" data-pk="front_menu_4_of_5_label" data-type="text">Checkout</span></span></span>
        		    	        		</li>
    
    		    <li class="breadcrumb-item py-2 px-3 breadcrumb-item-disabled" aria-current="page">
    		    	<span class="d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill d-flex"></i> <span class="breadcrumb-item-text"><span class="wc-editable" data-pk="front_menu_5_of_5_label" data-type="text">Finish</span></span></span>
        		</li>
        				  </ol>
		</nav>

		<div class="progress w-100 rounded-0" role="progressbar" aria-label="Default striped example" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100" style="height: 5px;">
		  <div class="progress-bar progress-bar-striped bg-primary progress-bar-animated" style="width: 80%"></div>
		</div>
	</div>
 </div>		<div class="col-xl-3 col-lg-4">
			<div class="card mb-3 cms-e-section">
	<div class="card-header">
		<div class="h6 mb-0 pt-2 pb-2"><span class="wc-editable" data-pk="ws_car_par_detail" data-type="text">Car Park details</span></div>
	</div>

	<ul class="list-group list-group-flush mb-0">

	    <li class="list-group-item d-flex justify-content-between lh-sm p-3">
	        <div class="opacity-90">
                <span class="wc-editable" data-pk="ws_location" data-type="text">Location</span>:</div>
	        
	        <strong>
	        	<span class="productDescription wc-editable wc-editable-default"
                 data-model="pjCarParkingLocation" data-field="name" data-foreign_id="4" data-type="text"id="locStep3"></span>
	        </strong>
	    </li>
	    
	    	    	
	    		    

	    <li class="list-group-item d-flex justify-content-between lh-sm p-3">
	        <div class="opacity-90"><span class="wc-editable" data-pk="ws_from" data-type="text"id="entryStep3">From</span>:</div>
	       	
	    </li>

	    <li class="list-group-item d-flex justify-content-between lh-sm p-3">
	        <div class="opacity-90"><span class="wc-editable" data-pk="ws_to" data-type="text"id="exitStep3">To</span>:</div>
	       	
	    </li>

	    			
						<li class="list-group-item d-flex justify-content-between lh-sm p-3 gap-3"id="extrasSummary">
		        <div class="opacity-90"><span class="wc-editable" data-pk="front_extras" data-type="text">Extras</span>:</div>
				<div class="text-end">
                <span class="text-muted">No extras selected</span>
                	
                	                		
                		                </div>
                		       	
		       	
		    </li>
				</ul>
 </div>		</div>

		<div class="col-xl-9 col-lg-8">
			<div class="card mb-3 cms-e-section">
	<div class="card-header">
		<div class="h6 mb-0 pt-2 pb-2"><span class="wc-editable" data-pk="ws_price" data-type="text">Price</span></div>
	</div>

	<div class="card-body">
				<input type="hidden" name="rental_price" value="36">
		<input type="hidden" name="out_of_hours_price" value="0">
		<input type="hidden" name="extra_price" value="2">
		<input type="hidden" name="sub_total" value="38">
		<input type="hidden" name="tax" value="2">
		<input type="hidden" name="total" value="47.6">
		<input type="hidden" name="deposit" value="4.76">

		<div class="row">
			<div class="col-lg-6">
				<div class="d-flex flex-wrap justify-content-between border-bottom">
					<div class="p-2"> <span class="wc-editable" data-pk="front_car_space" data-type="text">Parking price</span>: </div>

					<div class="p-2 text-end">
                    <div class="fw-bold" id="parkingPrice"></div>

											</div>
				</div>


			
				<div class="d-flex flex-wrap justify-content-between border-bottom">
					<div class="p-2"><span class="wc-editable" data-pk="front_extras" data-type="text">Extras</span>:</div>

					<div class="p-2 text-end">
                    <div class="fw-bold" id="extrasTotal"></div>
											</div>
				</div>
								
									
								</div>

			<div class="col-lg-6">
				<div class="d-flex flex-wrap justify-content-between">
					<div class="p-2">
					<div class="fs-4"><span class="wc-editable" data-pk="front_sub_total" data-type="text">Sub-total</span></div>
											<div class="fst-italic">
							(<span class="wc-editable" data-pk="ws_with_vat_included" data-type="text">with VAT included</span>)						</div>
											</div>

					<div class="p-2 text-end">
                    <div class="fw-bold" id="subTotal"></div>
					
											</div>
				</div>
							<div class="d-flex flex-wrap justify-content-between border-bottom">
					<div class="p-2"> VAT (20%) </div>

					<div class="p-2 text-end fw-bold" id="vatAmount"></div>

				</div>
									
					
				<div class="d-flex flex-wrap justify-content-between border-bottom">
					<div class="p-2 fs-4"> <span class="wc-editable" data-pk="front_total" data-type="text">Total</span> </div>

					<div class="p-2 text-end fw-bold fs-4" id="finalTotal"></div>

				</div>

							
							</div>
		</div>
	</div>
 </div>
		
		
	
	
	<form class="checkout-form pjCpbCheckoutform" action="" method="post" enctype="multipart/form-data" accept-charset="utf-8" novalidate="novalidate">
	<input type="hidden" name="cp_checkout" value="1">
	
	<div class="card mb-3 cms-e-section">
	<div class="card-header ">
		<div class="h6 mb-0 pt-2 pb-2"><span class="wc-editable" data-pk="front_personal_details" data-type="text">Personal details</span></div>
	</div>

	<div class="card-body">
	                
            <div class="row">			<div class="col-lg-4 col-md-6">
				<div class="form-floating mb-3">
					<select name="c_title" id="c_title-0" class="form-select" data-msg-required="This field is required."required>
						<option value="">---</option>
						<option value="mr">Mr.</option><option value="mrs">Mrs.</option>			</select>

					<label for="c_title-0"><span class="wc-editable" data-pk="front_title" data-type="text">Title</span>:</label>
				</div>
			</div>
						<div class="col-lg-4 col-md-6">
			  	<div class="form-floating mb-3">
			    	<input type="text" name="c_name-0" id="c_name-0" placeholder="----" class="form-control required" value="" data-msg-required="This field is required." aria-required="true"required>

			    	<label for="c_name-0"><span class="wc-editable" data-pk="front_name" data-type="text">Name</span><span class="asterisk">*</span>:</label>
			  	</div>
			</div>
						<div class="col-lg-4 col-md-6">
			  	<div class="form-floating mb-3">
			    	<input type="text" name="c_email-0" id="c_email-0" placeholder="----" class="form-control email required" value="" data-msg-required="This field is required." data-msg-email="Email is invalid." aria-required="true"required>

			    	<label for="c_email-0"><span class="wc-editable" data-pk="front_email" data-type="text">Email</span><span class="asterisk">*</span>:</label>
			  	</div>
			</div>
			</div><div class="row">			<div class="col-lg-4 col-md-6">
				<div class="form-floating form-floating-group mb-3">
					
                    <input type="tel" name="c_phone" id="c_phone-0" value="" class=" required" data-msg-required="This field is required." maxlength="255" placeholder="Phone" aria-required="true"required>

                    
				</div>
			</div>
						<div class="col-lg-4 col-md-6">
			  	<div class="form-floating mb-3">
			    	<input type="text" name="c_address" id="c_address-0" placeholder="----" class="form-control" value="" data-msg-required="This field is required."required>
			    	<label for="c_address-0"><span class="wc-editable" data-pk="front_address" data-type="text">Address</span>:</label>
			  	</div>
			</div>
						
			 </div></div>
 </div>		
			
			
			
		</div>
	</div>
			<div class="card mb-3 cms-e-section">
		<div class="card-header">
			<div class="h6 mb-0 pt-2 pb-2"><span class="wc-editable" data-pk="front_car_details" data-type="text">Car details</span></div>	
		</div>

		<div class="card-body">
			<div class="row">
					<div class="col-lg-4 col-md-6">
	  	<div class="form-floating mb-3">
	    	<input type="text" placeholder="---" name="c_regno" id="c_regno-0" class="form-control required" value="" data-msg-required="This field is required." aria-required="true"required>
	    	
	    	<label for="c_regno-0"><span class="wc-editable" data-pk="front_regno" data-type="text">License no.</span><span class="asterisk">*</span>:</label>
	  	</div>
	</div>
		
				</div>
		</div>
	</div>
			
			
		
    <div class="card mb-3 cms-e-section">
			<div class="card-header">
				<div class="h6 mb-0 pt-2 pb-2"><span class="wc-editable" data-pk="front_payment_details" data-type="text">Payment details</span></div>	
			</div>

			<div class="card-body">
				    				    				
    				<div class="row">
    					<div class="col-md-6">
    						<div class="form-floating mb-3">
    							<select name="payment_method" id="payment_method-0" class="form-select required" data-msg-required="This field is required." aria-required="true"required>
    								<option value="">-- Choose --</option>
    								<option value="bank">Bank Account</option><option value="wish money">Whish Money-70762555</option> <option value="cash">on arrive</option>   							</select>
    
    							<label for="payment_method-0"><span class="wc-editable" data-pk="front_payment_method" data-type="text">Payment method</span> *:</label>
    						</div>
    					</div>
    					    					<div class="col-md-6 pjCpbBankWrap d-none">
    						<div class="form-floating form-floating-fake mb-3">
    					    	<div class="text-muted form-control"></div>
    					    	<label><span class="wc-editable" data-pk="front_bank_account" data-type="text">Bank account</span></label>
    					  	</div>
    					</div>
    				</div>
    				
				
    					    				
				</div>
			</div>
		</div>
		
    <div class="d-flex justify-content-between gap-2 cms-e-section mt-4">
  <!-- Back button -->
  <button type="button" onclick="goBackToStep2()" class="btn btn-secondary btn-md">
    ← Back
  </button>

  <!-- Continue button -->
  <button type="button" onclick="validateStep3()" class="btn btn-primary btn-lg checkout-form hvr-forward">
    <span class="wc-editable" data-pk="front_btn_review_confirm" data-type="action">Review & Confirm</span>
  </button>
 </div>


 </form>	
 

 </div></div>
 

</div>
<!-- finish P;3-->

 <!--start P:4-->
<div id="step4" style="display:none;">

    <div class="pjCpContainer" data-index="0">
        <div class="container pt-4 pb-4">
            <nav aria-label="breadcrumb" class="w-100">
                <ol class="breadcrumb breadcrumb-main mb-0">
                    <li class="breadcrumb-item py-2 px-3 pjCrBtnPassed">
                        <a href="javascript:void(0);" rel="1" data-space_id="0" data-offer_id="0" class="d-flex align-items-center gap-2 crBreadcrumbsEl pjCrBtn">
                            <i class="bi bi-calendar3 d-flex"></i> 
                            <span class="breadcrumb-item-text"><span class="wc-editable" data-pk="front_menu_1_of_5_label" data-type="text">When and Where</span></span>
                        </a>
                    </li>
                    <li class="breadcrumb-item py-2 px-3 pjCrBtnPassed">
                        <a href="javascript:void(0);" rel="2" data-space_id="0" data-offer_id="0" class="crBreadcrumbsEl pjCrBtn">
                            <span class="d-flex align-items-center gap-2">
                                <i class="bi bi-search d-flex"></i> 
                                <span class="breadcrumb-item-text"><span class="wc-editable" data-pk="front_menu_2_of_5_label" data-type="text">Choose a space</span></span>
                            </span>
                        </a>
                    </li>
                    <li class="breadcrumb-item py-2 px-3 pjCrBtnPassed" aria-current="page">
                        <a href="javascript:void(0);" rel="3" data-space_id="7" data-offer_id="2" class="crBreadcrumbsEl pjCrBtn">
                            <span class="d-flex align-items-center gap-2">
                                <i class="bi bi-plus-circle-dotted d-flex"></i> 
                                <span class="breadcrumb-item-text"><span class="wc-editable" data-pk="front_menu_3_of_5_label" data-type="text">Select Extras</span></span>
                            </span>
                        </a>
                    </li>
                    <li class="breadcrumb-item py-2 px-3 pjCrBtnPassed" aria-current="page">
                        <a href="javascript:void(0);" rel="4" data-space_id="7" data-offer_id="2" class="crBreadcrumbsEl pjCrBtn">
                            <span class="d-flex align-items-center gap-2">
                                <i class="bi bi-shield-check d-flex"></i> 
                                <span class="breadcrumb-item-text"><span class="wc-editable" data-pk="front_menu_4_of_5_label" data-type="text">Checkout</span></span>
                            </span>
                        </a>
                    </li>
                    <li class="breadcrumb-item py-2 px-3 pjCrBtnActive" aria-current="page">
                        <span class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill d-flex"></i> 
                            <span class="breadcrumb-item-text"><span class="wc-editable" data-pk="front_menu_5_of_5_label" data-type="text">Finish</span></span>
                        </span>
                    </li>
                </ol>
            </nav>

            <div class="progress w-100 rounded-0" role="progressbar" aria-label="Default striped example" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100" style="height: 5px;">
                <div class="progress-bar progress-bar-striped bg-primary progress-bar-animated" style="width: 100%"></div>
            </div>

            <div class="row">
                <div class="col-xl-3 col-lg-4">
                    <div class="card mb-3 cms-e-section">
                        <div class="card-header">
                            <div class="h6 mb-0 pt-2 pb-2">
                                <span class="wc-editable" data-pk="ws_car_par_detail" data-type="text">Car Park details</span>
                            </div>
                        </div>
                        <ul class="list-group list-group-flush mb-0">
                            <li class="list-group-item d-flex justify-content-between lh-sm p-3">
                                <div class="opacity-90"><span class="wc-editable" data-pk="ws_location" data-type="text">Location</span>:</div>
                                <strong><span class="productDescription wc-editable wc-editable-default" data-model="pjCarParkingLocation" data-field="name" data-foreign_id="4" data-type="text" id="locStep4"></span></strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between lh-sm p-3">
                                <div class="opacity-90"><span class="wc-editable" data-pk="ws_from" data-type="text">From</span>:</div>
                                <div class="text-end">
                                    <br>
                                    <div role="button" tabindex="0" class="text-small cl-link pjCpbChangeDates" id="entryStep4"></div>
                                </div>
                            </li>
                        

                            <li class="list-group-item d-flex justify-content-between lh-sm p-3">
                                <div class="opacity-90"><span class="wc-editable" data-pk="ws_to" data-type="text">To</span>:</div>
                                <div class="text-end">
                                    <br>
                                    <div role="button" tabindex="0" class="text-small cl-link pjCpbChangeDates" id="exitStep4"></div>
                                </div>
                            </li>
                       

                            <li class="list-group-item d-flex justify-content-between lh-sm p-3 gap-3"id="extrasSummary">
                                <div class="opacity-90"><span class="wc-editable" data-pk="front_extras" data-type="text">Extras</span>:</div>
                                <span class="text-muted">No extras selected</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-xl-9 col-lg-8">
                    <div class="formPayment">
                        <form action="" method="post">
                            <input type="hidden" name="cp_preview" value="1">
                            <input type="hidden" name="from_date" id="hidden_from_date">
                            <input type="hidden" name="to_date" id="hidden_to_date">
                            <input type="hidden" name="location" id="hidden_location">
                            <input type="hidden" name="total_price" id="hidden_total_price">
                            <input type="hidden" name="entry_time" id="hidden_entry_time">
                            <input type="hidden" name="exit_time" id="hidden_exit_time">
                          

                        



                            
                            <div class="card mb-3 cms-e-section">
                                <div class="card-header">
                                    <div class="h6 mb-0 pt-2 pb-2">
                                        <span class="wc-editable" data-pk="front_personal_details" data-type="text">Personal details</span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-floating form-floating-fake mb-3">
                                                <div class="form-control" id="display_title"></div>
                                                <label><span class="wc-editable" data-pk="front_title" data-type="text">Title</span>:</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating form-floating-fake mb-3">
                                                <div class="form-control" id="display_name"></div>
                                               <input type="hidden" name="name" id="hidden_name">
                                                <label>Name:</label>
                                                
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating form-floating-fake mb-3">
                                                <div class="form-control" id="display_email"></div>
                                                <input type="hidden" name="email" id="hidden_email">
                                                <label>email:</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating form-floating-fake mb-3">
                                                <div class="form-control" id="display_phone"></div>
                                                <input type="hidden" name="phone" id="hidden_phone">
                                                <label>phone:</label>
                                            </div>
                                        </div>

                                        
                


                                        <div class="col-md-6">
                                            <div class="form-floating form-floating-fake mb-3">
                                                <div class="form-control" id="display_address"></div>
                                                <input type="hidden" name="address" id="hidden_address">
                                                <label>address:</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card mb-3 cms-e-section">
                                <div class="card-header">
                                    <div class="h6 mb-0 pt-2 pb-2">
                                        <span class="wc-editable" data-pk="front_car_details" data-type="text">Car details</span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-floating form-floating-fake mb-3">
                                                <div class="form-control" id="display_license"></div>
                                                <input type="hidden" name="license" id="hidden_license">
                                                <label>license:</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card mb-3 cms-e-section">
                                <div class="card-header">
                                    <div class="h6 mb-0 pt-2 pb-2">
                                        <span class="wc-editable" data-pk="front_payment_details" data-type="text">Payment details</span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-floating form-floating-fake mb-3">
                                                <div class="form-control"id="display_payment_method"></div>
                                                <label><span class="wc-editable" data-pk="front_payment_method" data-type="text">Payment method</span></label>
                                                <input type="hidden" name="payment_method" id="hidden_payment_method">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card mb-3 cms-e-section">
                                <div class="card-header">
                                    <div class="h6 mb-0 pt-2 pb-2">
                                        <span class="wc-editable" data-pk="front_price_details" data-type="text">Price details</span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-floating form-floating-fake mb-3">
                                            <div class="form-control" id="parkingPrice4"></div>
                                                <label><span class="wc-editable" data-pk="front_car_space" data-type="text">Parking price</span>:</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-floating form-floating-fake mb-3">
                                            <div class="form-control" id="extrasTotal4"></div>
                                                <label><span class="wc-editable" data-pk="front_extras" data-type="text">Extras</span>:</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-floating form-floating-fake mb-3">
                                            <div class="form-control" id="subTotal4"></div>
                                                <label><span class="wc-editable" data-pk="front_sub_total" data-type="text">Sub-total</span>:</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-floating form-floating-fake mb-3">
                                            <div class="form-control" id="vatAmount4"></div>
                                                <label>VAT (20%):</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-floating form-floating-fake mb-3">
                                            <div class="form-control" id="finalTotal4"></div>
                                                <label><span class="wc-editable" data-pk="front_total" data-type="text">Total</span>:</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-4">
  <!-- Back button on the left -->
  <button type="button" class="btn btn-secondary btn-md" onclick="goBackToStep3()">
    ← Back
  </button>

  <!-- Confirm button on the right -->
  <button type="submit" name="submit" class="btn btn-primary btn-lg pjCpbBackToCheckout hvr-forward" data-space_id="7">
    <span class="wc-editable" data-pk="center_btn_back" data-type="action">Confirm</span>
  </button>
 </div>

                        </form>
                       

                    </div>
                </div>
            </div>

          
        </div>
    </div>









</div>
<!-- finish P;4-->

<!--start P:5-->
<div id="step5" style="display:none;">

 <div class="container text-center pt-5 pb-5">
	<div class="row">
		<div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1">
			<div class="cms-e-section">
							<div class="alert alert-primary" role="alert"><span class="wc-editable" data-pk="front_final_message_1" data-type="text">Your reservation has been successfully sent to the administrator.</span> </div>
								<div class="card mb-3">
					<div class="card-header">
						<div class="h6 mb-0 pt-2 pb-2"><span class="wc-editable" data-pk="front_final_message_2" data-type="text">Your Reference ID is</span> 
                      <strong id="refCodeDisplay">---</strong>
                             </div>
					</div>
					
					<div class="card-body">
						<span class="wc-editable" data-pk="front_final_message_4" data-type="text">You can review details about your reservation at Manage Booking screen. You need to use your email and the reservation Reference ID.</span>					</div>

					<div class="card-footer d-flex flex-wrap justify-content-between gap-2">
          <a target="_blank" id="printLink" class="btn btn-secondary hvr-forward">
                 <i class="bi bi-printer"></i>  Print Details
                          </a>
                          <script>
  window.addEventListener('DOMContentLoaded', function () {
    const refCode = new URLSearchParams(window.location.search).get('ref');
    const printLink = document.getElementById('printLink');
    
    if (refCode && printLink) {
      printLink.href = `print.php?ref=${encodeURIComponent(refCode)}`;
    }
  });
              </script>

                        						
					</div>
				</div>
							</div>
		</div>
	</div>
 </div>

</div> 
<!-- finish P;5-->




<!--start P:6 history-->
<div id="step6" style="display: none;">
  <div class="container py-5">
    <h2 class="text-center mb-4 fw-bold">My Booking History</h2>

    <?php
    $user_id = $_SESSION['user_id'];
    $result = mysqli_query($conn, "SELECT * FROM booking WHERE user_id = '$user_id' ORDER BY start_time DESC");

    if (mysqli_num_rows($result) > 0) {
      echo '<div class="row justify-content-center">';
      while ($row = mysqli_fetch_assoc($result)) {

        // Sanitize location for SQL and display
        $location = mysqli_real_escape_string($conn, $row['location']);

        // Fetch lat/lon from parking_lots
        $directionsQuery = "SELECT location_lat, location_lon FROM parking_lots WHERE name = '$location'";
        $directionsResult = mysqli_query($conn, $directionsQuery);
        $googleMapsLink = null;

        if ($directionsResult && mysqli_num_rows($directionsResult) > 0) {
          $directionsRow = mysqli_fetch_assoc($directionsResult);
          $lat = $directionsRow['location_lat'];
          $lon = $directionsRow['location_lon'];
          $googleMapsLink = "https://www.google.com/maps/dir/?api=1&destination=$lat,$lon";
        }

        echo '<div class="col-md-10 col-lg-8 mb-4">';
        echo '<div class="border rounded p-4 shadow-sm bg-white">';
        echo '<div class="mt-3">';
        echo '<strong>Booked On:</strong><br>';
        echo '<span class="text-muted">' . date("Y-m-d H:i:s", strtotime($row['booking_created_at'])) . '</span>';
        echo '</div>';

        echo '<div class="d-flex justify-content-between align-items-center mb-2">';
        echo '<h5 class="mb-0 text-primary"><i class="bi bi-geo-alt"></i> ' . htmlspecialchars($row['location']) . '</h5>';
        echo '<span class="badge bg-secondary">Ref: ' . htmlspecialchars($row['reference_code']) . '</span>';
        echo '</div>';

        echo '<hr>';

        echo '<div class="row mb-3">';
        echo '<div class="col-sm-6">';
        echo '<strong>Entry Time:</strong><br>';
        echo '<span class="text-muted">' . date("Y-m-d H:i:s", strtotime($row['start_time'])) . '</span>';
        echo '</div>';
        echo '<div class="col-sm-6">';
        echo '<strong>Exit Time:</strong><br>';
        echo '<span class="text-muted">' . date("Y-m-d H:i:s", strtotime($row['end_time'])) . '</span>';
        echo '</div>';
        echo '</div>';

        echo '<div class="row">';
        echo '<div class="col-sm-6">';
        echo '<strong>Payment Method:</strong><br>';
        echo '<span class="badge bg-light text-dark">' . htmlspecialchars($row['payment_method']) . '</span>';
        echo '</div>';
        echo '<div class="col-sm-6">';
        echo '<strong>Status:</strong><br>';
        echo '<span class="badge bg-success">Confirmed</span>';

        echo '</div>';
        echo '</div>';

        if ($googleMapsLink) {
          echo '<div class="d-flex justify-content-end mt-3">';
          echo '<a href="' . $googleMapsLink . '" target="_blank" class="btn btn-outline-primary">Get Directions</a>';
          echo '</div>';
        } else {
          echo '<div class="mt-3 text-end">';
          echo '<span class="text-muted">Directions not available.</span>';
          echo '</div>';
        }

        echo '</div>'; // end card
        echo '</div>'; // end column
      }
      echo '</div>'; // end row
    } else {
      echo '<div class="alert alert-info text-center">No bookings yet. Start reserving your parking spot today!</div>';
    }
    ?>
  </div>
</div>

<!-- finish P;6 history-->


<script>
  
   let selectedLocation = '';
    function showStep1() {
        document.getElementById('content').style.display = 'none';
        document.getElementById('step1').style.display = 'block';
      // Get selected location from dropdown
      const dropdown = document.getElementById('dropdown');
      selectedLocation = dropdown.options[dropdown.selectedIndex].text;

      // Set location text in all steps
      document.getElementById('locStep1').textContent = selectedLocation;
      document.getElementById('locStep2').textContent = selectedLocation;
      document.getElementById('locStep3').textContent = selectedLocation;
      document.getElementById('locStep4').textContent = selectedLocation;
      
      //date time
      const entryDate = document.getElementById('entryDate').value;
      const entryTime = document.getElementById('entryTime').value;
      const exitDate = document.getElementById('exitDate').value;
      const exitTime = document.getElementById('exitTime').value;
      const entry = `${entryDate}, ${entryTime}`;
      const exit = `${exitDate}, ${exitTime}`;

      for (let i = 1; i <= 4; i++) {
        
        document.getElementById(`entryStep${i}`).textContent = entry;
          document.getElementById(`exitStep${i}`).textContent = exit; }

          
    }
    function selectParking(type) {
  if (type === 'Indoor') {
    document.getElementById('parkingIndoor').checked = true;
  } else {
    document.getElementById('parkingOutdoor').checked = true;
  }
  showStep2(); // Move to next step
}
    function showStep2() {
      
      document.getElementById('step1').style.display = 'none';
      document.getElementById('step2').style.display = 'block';
      
     
    }
    function showStep3() {
      document.getElementById('step2').style.display = 'none';
      document.getElementById('step3').style.display = 'block';
      updatePriceBreakdown();

// Attach event listeners on extras checkboxes to recalculate when toggled (for dynamic updates on Step 3)
document.getElementById('washExterior').onchange = updatePriceBreakdown;
document.getElementById('washElite').onchange   = updatePriceBreakdown;
    }
    function showStep4() {
  const title = document.getElementById('c_title-0').value;
  const name = document.getElementById('c_name-0').value;
  const email = document.getElementById('c_email-0').value;
  const phone = document.getElementById('c_phone-0').value;
  const address = document.getElementById('c_address-0').value;
  const license = document.getElementById('c_regno-0').value;
  const entryDate = document.getElementById('entryDate').value;
  const entryTime = document.getElementById('entryTime').value;
  const exitDate = document.getElementById('exitDate').value;
  const exitTime = document.getElementById('exitTime').value;

  // Set hidden input values
  document.getElementById('hidden_name').value = name;
  document.getElementById('hidden_email').value = email;
  document.getElementById('hidden_phone').value = phone;
  document.getElementById('hidden_license').value = license;
  document.getElementById('hidden_from_date').value = entryDate;
  document.getElementById('hidden_to_date').value = exitDate;
  document.getElementById('hidden_entry_time').value = entryTime;
  document.getElementById('hidden_exit_time').value = exitTime;
  document.getElementById('hidden_location').value = selectedLocation;

  const paymentSelect = document.getElementById('payment_method-0');
  const selectedPaymentMethod = paymentSelect.options[paymentSelect.selectedIndex].text;
  document.getElementById('display_payment_method').innerText = selectedPaymentMethod;
  document.getElementById('hidden_payment_method').value = selectedPaymentMethod;

  // Visual display
  document.getElementById('display_title').innerText = title;
  document.getElementById('display_name').innerText = name;
  document.getElementById('display_email').innerText = email;
  document.getElementById('display_phone').innerText = phone;
  document.getElementById('display_address').innerText = address;
  document.getElementById('display_license').innerText = license;
  document.getElementById('entryStep4').innerText = entryDate + ', ' + entryTime;
  document.getElementById('exitStep4').innerText = exitDate + ', ' + exitTime;

  document.getElementById('step3').style.display = 'none';
  document.getElementById('step4').style.display = 'block';
  updatePriceBreakdown();
}

    function showStep5() {
      document.getElementById('step4').style.display = 'none';
      document.getElementById('step5').style.display = 'block';
    }
    function showStep6() {
    hideAllSteps();
    document.getElementById("step6").style.display = "block";
  }
  
  function goBackToStep0() {
    document.getElementById('step1').style.display = 'none';
    document.getElementById('content').style.display = 'block';
  }
  function goBackToStep1() {
  document.getElementById('step2').style.display = 'none';
  document.getElementById('step1').style.display = 'block';
}
function goBackToStep2() {
  document.getElementById('step3').style.display = 'none';
  document.getElementById('step2').style.display = 'block';
}
function goBackToStep3() {
  document.getElementById('step4').style.display = 'none';
  document.getElementById('step3').style.display = 'block';
}


  

</script>




<script>
  function updateExtrasSummary() {//extras
    let selectedExtras = [];

    // Check which buttons are in "Remove" state
    if (document.getElementById('toggleButton').textContent.trim() === 'Remove') {
      selectedExtras.push("Car wash - exterior");
    }
    if (document.getElementById('toggleButton2').textContent.trim() === 'Remove') {
      selectedExtras.push("Car wash - the elite");
    }

    const summaryText = selectedExtras.length > 0 ? selectedExtras.join(', ') : 'No extras selected';

    // Update all extrasSummary elements in steps 2, 3, and 4
    const summaries = document.querySelectorAll('#extrasSummary .text-muted, #extrasSummary strong');
    summaries.forEach(span => {
      span.textContent = summaryText;
    });
  }
  
  function toggleAction() {
  const btn = document.getElementById('toggleButton');
  const checkbox = document.getElementById('washExterior');
  const isAdding = btn.textContent.trim() === 'Add';
  btn.textContent = isAdding ? 'Remove' : 'Add';
  btn.classList.toggle('active');
  checkbox.checked = isAdding;
  updateExtrasSummary();
}

function toggleAction2() {
  const btn = document.getElementById('toggleButton2');
  const checkbox = document.getElementById('washElite');
  const isAdding = btn.textContent.trim() === 'Add';
  btn.textContent = isAdding ? 'Remove' : 'Add';
  btn.classList.toggle('active');
  checkbox.checked = isAdding;
  updateExtrasSummary();
}

</script>

  <script>
  window.addEventListener('DOMContentLoaded', function () {
    const urlParams = new URLSearchParams(window.location.search);
    const refCode = urlParams.get('ref');
    if (refCode) {
      document.getElementById('refCodeDisplay').textContent = refCode;
    }
  });
</script>
<script>
  window.addEventListener('DOMContentLoaded', function () {
    const urlParams = new URLSearchParams(window.location.search);
    const step = urlParams.get('step');

    // Hide all steps first
    hideAllSteps();

    // Show specific step
    if (step === '1') document.getElementById('step1').style.display = 'block';
    else if (step === '2') document.getElementById('step2').style.display = 'block';
    else if (step === '3') document.getElementById('step3').style.display = 'block';
    else if (step === '4') document.getElementById('step4').style.display = 'block';
    else if (step === '5') document.getElementById('step5').style.display = 'block';
    else if (step === '6') document.getElementById('step6').style.display = 'block';
    else document.getElementById('content').style.display = 'block'; // step0 fallback
  });

  function hideAllSteps() {
    const stepIds = ['content', 'step1', 'step2', 'step3', 'step4', 'step5', 'step6'];
    stepIds.forEach(id => {
      const el = document.getElementById(id);
      if (el) el.style.display = 'none';
    });
  }
</script>



  <!-- Define pricing constants -->
  <script>
    const RATE_OUTDOOR = 2.0;       // $2 per hour for outdoor parking
    const RATE_INDOOR = 3.5;        // $3.5 per hour for indoor parking
    const PRICE_WASH_EXTERIOR = 15; // $15 for exterior car wash per reservation
    const PRICE_WASH_ELITE = 20;    // $20 for elite car wash per reservation
    const VAT_RATE = 0.20;          // 20% VAT

    // Helper function to calculate and display the cost breakdown
    function updatePriceBreakdown() {
      // Get selected parking type (assumes radio buttons with name="parkingType")
      let type = document.querySelector('input[name="parkingType"]:checked');
      let hourlyRate = 0;
      if (type) {
        hourlyRate = (type.value === 'Indoor') ? RATE_INDOOR : RATE_OUTDOOR;
      }

      // Get entry and exit date/time values
      let entryDate = document.getElementById('entryDate').value;
      let entryTime = document.getElementById('entryTime').value;
      let exitDate  = document.getElementById('exitDate').value;
      let exitTime  = document.getElementById('exitTime').value;

      // Calculate duration in hours (using both date and time)
      let start = new Date(entryDate + 'T' + entryTime);
      let end   = new Date(exitDate + 'T' + exitTime);
      let durationHours = (end - start) / (1000 * 60 * 60);  // difference in hours
      if (durationHours < 0 || isNaN(durationHours)) {
        durationHours = 0; // fallback if dates are invalid
      }

      // Calculate parking price based on duration and selected type
      let parkingCost = hourlyRate * durationHours;

      // Calculate extras total (based on selected car wash options)
      let extrasCost = 0;
      if (document.getElementById('washExterior')?.checked) {
        extrasCost += PRICE_WASH_EXTERIOR;
      }
      if (document.getElementById('washElite')?.checked) {
        extrasCost += PRICE_WASH_ELITE;
      }

      // Calculate subtotal, VAT, and final total
      let subTotal = parkingCost + extrasCost;
      let vatAmount = subTotal * VAT_RATE;
      let finalTotal = subTotal + vatAmount;

      // Format numbers to two decimal places for currency display
      parkingCost = parkingCost.toFixed(2);
      extrasCost  = extrasCost.toFixed(2);
      subTotal    = subTotal.toFixed(2);
      vatAmount   = vatAmount.toFixed(2);
      finalTotal  = finalTotal.toFixed(2);

      // Update the HTML elements in Step 3 and Step 4 with these values
      // (Make sure the IDs below match the span IDs you add in the HTML for the breakdown)
      if (document.getElementById('parkingPrice')) {
        document.getElementById('parkingPrice').innerText = parkingCost;
        document.getElementById('extrasTotal').innerText = extrasCost;
        document.getElementById('subTotal').innerText = subTotal;
        document.getElementById('vatAmount').innerText = vatAmount;
        document.getElementById('finalTotal').innerText = finalTotal;
      }
      if (document.getElementById('parkingPrice4')) {
        // If Step 4 has separate elements (with IDs ending in 4, for example)
        document.getElementById('parkingPrice4').innerText = parkingCost;
        document.getElementById('extrasTotal4').innerText = extrasCost;
        document.getElementById('subTotal4').innerText = subTotal;
        document.getElementById('vatAmount4').innerText = vatAmount;
        document.getElementById('finalTotal4').innerText = finalTotal;
        document.getElementById('hidden_total_price').value = finalTotal;

      }
    }
    document.addEventListener('DOMContentLoaded', function () {//for prevent past date
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('entryDate').setAttribute('min', today);
    document.getElementById('exitDate').setAttribute('min', today);
  });
  
  function validateStep0AndProceed() {
  const entryDate = document.getElementById("entryDate").value;
  const entryTime = document.getElementById("entryTime").value;
  const exitDate = document.getElementById("exitDate").value;
  const exitTime = document.getElementById("exitTime").value;

  if (!entryDate || !entryTime || !exitDate || !exitTime) {
    alert("Please fill in all date and time fields.");
    return;
  }

  const entryDateTime = new Date(`${entryDate}T${entryTime}`);
  const exitDateTime = new Date(`${exitDate}T${exitTime}`);

  if (exitDateTime <= entryDateTime) {
    alert("❌ Exit date/time must be after entry date/time.");
    return;
  }

  // ✅ Valid - proceed to Step 1
  showStep1();
}


  function validateStep3() {
    // Get the form inside step 3
    const form = document.querySelector('#step3 form');

    // If all required fields are valid, go to step 4
    if (form.checkValidity()) {
      showStep4();  // Your existing function to go to the next step
    } else {
      form.reportValidity();  // This shows browser built-in validation messages
    }
  }



  </script>
 




    <div class="container-fluid mx-auto p-0 mt-5 bg-color-fafafa p-5">
        <h1 class="fw-bold">Quick and easy!</h1>

        <div class="row mx-auto mt-5 font-400">
            <div class="col">
            Here, you can easily reserve a parking spot for your vehicle in advance. No more circling the block looking for a parking space, or wasting time and money on parking meters. With our convenient online reservation system, you can guarantee a secure parking spot and save time when you arrive.
            </div>
            <div class="col">
            Making a reservation is quick and easy. Simply select the date and time you need to park, choose your preferred parking spot, and complete the payment process. You'll receive a confirmation email with all the details of your reservation, including the location of your reserved parking spot.
            </div>
        </div>
    </div>

    <?php require_once 'partials/footer.php'; ?>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const inputs = ["entryDate", "entryTime", "exitDate", "exitTime", "dropdown"];

  inputs.forEach(id => {
    const input = document.getElementById(id);
    if (input) {
      // Save to sessionStorage on change
      input.addEventListener("change", () => {
        sessionStorage.setItem(id, input.value);
      });

      // Restore from sessionStorage on load
      const savedValue = sessionStorage.getItem(id);
      if (savedValue) {
        input.value = savedValue;
      }
    }
  });
});
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>