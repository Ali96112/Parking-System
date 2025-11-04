<?php
session_start(); // ALWAYS needed to access $_SESSION
?>


<!DOCTYPE html>
<html lang="en">

<?php require_once 'partials/head.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<body>

    <?php require_once 'partials/navbar.php'; ?>

  <!-- Hero Section -->
  <div class="row mt-5 position-relative m-0">
    <img class="w-100 p-0" src="./images/sign-in.webp" alt="">
    <div class="overlay"></div>
    <div class="text-overlay" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; text-align: center;">
        <h1 style="font-size: 64px; font-weight: bold;">FAQ</h1>
        <p style="font-size: 24px;">Got a question? We're here to answer. If you don't see your question here, drop us a line.</p>
    </div>
</div> 


<div class="container my-3">
  <div class="cms-e-section" style="background-color: #000; color: #fff; padding: 20px; border-radius: 8px;">
    <div class="cl-group cl-group-box mb-2">
      <div role="button" data-bs-toggle="collapse" data-bs-target="#collapse-1" aria-expanded="false" aria-controls="collapse-1" class="collapsed d-flex justify-content-between align-items-center" style="cursor: pointer; padding: 15px; border: 1px solid #444; border-radius: 5px; background-color: #111;">
        <div class="d-flex align-items-center position-relative">
          <div class="cl-group-title m-0">
            <h3 class="h5 m-0" style="color: #fff;">Can I reserve a parking spot in advance?</h3>
          </div>
        </div>
        <div class="cl-group-icon d-flex cl-group-icon-sm"style="color: rgb(13, 110, 253);">
          <i class="bi bi-chevron-up"></i>
          <i class="bi bi-chevron-down"></i>
        </div>
      </div>
    </div>
    <div id="collapse-1" class="collapse">
      <div class="cl-group cl-group-box mt-2" style="padding: 15px; border: 1px solid #444; border-radius: 5px; background-color: #111;">
        <div class="cl-group-description">
          <p style="color: #ccc;">Yes, you can! Our system allows you to reserve your parking spot ahead of time by selecting your desired location, date, and time. This ensures that your space is secured before you arrive, saving you time and avoiding the hassle of searching for parking.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="container my-3">
  <div class="cms-e-section" style="background-color: #000; color: #fff; padding: 20px; border-radius: 8px;">
    <div class="cl-group cl-group-box mb-2">
      <div role="button" data-bs-toggle="collapse" data-bs-target="#collapse-2" aria-expanded="false" aria-controls="collapse-2" class="collapsed d-flex justify-content-between align-items-center" style="cursor: pointer; padding: 15px; border: 1px solid #444; border-radius: 5px; background-color: #111;">
        <div class="d-flex align-items-center position-relative">
          <div class="cl-group-title m-0">
            <h3 class="h5 m-0" style="color: #fff;">What are the parking rates?</h3>
          </div>
        </div>
        <div class="cl-group-icon d-flex cl-group-icon-sm" style="color: rgb(13, 110, 253);">
          <i class="bi bi-chevron-up"></i>
          <i class="bi bi-chevron-down"></i>
        </div>
      </div>
    </div>
    <div id="collapse-2" class="collapse">
      <div class="cl-group cl-group-box mt-2" style="padding: 15px; border: 1px solid #444; border-radius: 5px; background-color: #111;">
        <div class="cl-group-description">
          <p style="color: #ccc;">Our parking rates vary based on the type of space you choose:

Outdoor Parking: $2.00 per hour

Indoor Parking: $3.50 per hour

Additional services, such as car washes, are optional and charged separately. The total cost is calculated during the reservation process based on your selected time, location, and extras.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="container my-3">
  <div class="cms-e-section" style="background-color: #000; color: #fff; padding: 20px; border-radius: 8px;">
    <div class="cl-group cl-group-box mb-2">
      <div role="button" data-bs-toggle="collapse" data-bs-target="#collapse-3" aria-expanded="false" aria-controls="collapse-3" class="collapsed d-flex justify-content-between align-items-center" style="cursor: pointer; padding: 15px; border: 1px solid #444; border-radius: 5px; background-color: #111;">
        <div class="d-flex align-items-center position-relative">
          <div class="cl-group-title m-0">
            <h3 class="h5 m-0" style="color: #fff;">Are there any discounts available?</h3>
          </div>
        </div>
        <div class="cl-group-icon d-flex cl-group-icon-sm" style="color: rgb(13, 110, 253);">
          <i class="bi bi-chevron-up"></i>
          <i class="bi bi-chevron-down"></i>
        </div>
      </div>
    </div>
    <div id="collapse-3" class="collapse">
      <div class="cl-group cl-group-box mt-2" style="padding: 15px; border: 1px solid #444; border-radius: 5px; background-color: #111;">
        <div class="cl-group-description">
          <p style="color: #ccc;">Yes! We occasionally offer promotional discounts and seasonal offers. Registered users will be notified by email about any upcoming deals. Additionally, long-term bookings (e.g., daily or weekly) may be eligible for reduced rates depending on the parking location. Be sure to check the pricing during checkout or contact our support team for current offers.</p>
        </div>
      </div>
    </div>
  </div>
</div>





<div class="container my-3">
  <div class="cms-e-section" style="background-color: #000; color: #fff; padding: 20px; border-radius: 8px;">
    <div class="cl-group cl-group-box mb-2">
      <div role="button" data-bs-toggle="collapse" data-bs-target="#collapse-3" aria-expanded="false" aria-controls="collapse-3" class="collapsed d-flex justify-content-between align-items-center" style="cursor: pointer; padding: 15px; border: 1px solid #444; border-radius: 5px; background-color: #111;">
        <div class="d-flex align-items-center position-relative">
          <div class="cl-group-title m-0">
            <h3 class="h5 m-0" style="color: #fff;">What happens if I arrive late or leave early?</h3>
          </div>
        </div>
        <div class="cl-group-icon d-flex cl-group-icon-sm" style="color: rgb(13, 110, 253);">
          <i class="bi bi-chevron-up"></i>
          <i class="bi bi-chevron-down"></i>
        </div>
      </div>
    </div>
    <div id="collapse-3" class="collapse">
      <div class="cl-group cl-group-box mt-2" style="padding: 15px; border: 1px solid #444; border-radius: 5px; background-color: #111;">
        <div class="cl-group-description">
          <p style="color: #ccc;">If you arrive late or leave early, the reservation will still be held for the full booked duration. Refunds or adjustments are not issued for unused time, so we recommend selecting your times carefully.</p>
        </div>
      </div>
    </div>
  </div>
</div>


<div class="container my-5" style="background: url('./images/back-ground.jpg') no-repeat center center; background-size: 100% 100%; padding: 80px; border-radius: 5px; color: white;">
  <div class="row">
    <div class="col-md-6">
      <div class="mb-6">
        <h2 class="h4 text-initial-case" style="color: white; font-weight: bold;">
          Whether you're a first-time parker or a frequent user, this page provides valuable information to help make your parking experience as seamless as possible.
        </h2>
      </div>
    </div>
    <div class="col-md-6">
      <div>
        <p style="font-weight: bold; color: white;">
          We understand that parking can be a stressful and confusing experience, especially in busy areas. That's why we've created this FAQ page to help you find the answers you need quickly and easily. Browse through the questions and answers below to learn more about our parking services and facilities.
        </p>
        <p style="font-weight: bold; color: white;">
          If you have a question that isn't covered in this FAQ, please feel free to contact us directly. Our customer service team is here to assist you and ensure that your parking experience is hassle-free.
        </p>
      </div>
    </div>
  </div>
</div>


<div class="container my-3">
  <div class="cms-e-section" style="background-color: #000; color: #fff; padding: 20px; border-radius: 8px;">
    <div class="cl-group cl-group-box mb-2">
      <div role="button" data-bs-toggle="collapse" data-bs-target="#collapse-3" aria-expanded="false" aria-controls="collapse-3" class="collapsed d-flex justify-content-between align-items-center" style="cursor: pointer; padding: 15px; border: 1px solid #444; border-radius: 5px; background-color: #111;">
        <div class="d-flex align-items-center position-relative">
          <div class="cl-group-title m-0">
            <h3 class="h5 m-0" style="color: #fff;">Is my payment information secure?</h3>
          </div>
        </div>
        <div class="cl-group-icon d-flex cl-group-icon-sm" style="color: rgb(13, 110, 253);">
          <i class="bi bi-chevron-up"></i>
          <i class="bi bi-chevron-down"></i>
        </div>
      </div>
    </div>
    <div id="collapse-3" class="collapse">
      <div class="cl-group cl-group-box mt-2" style="padding: 15px; border: 1px solid #444; border-radius: 5px; background-color: #111;">
        <div class="cl-group-description">
          <p style="color: #ccc;">Yes, we use encrypted and secure payment gateways to ensure your payment details are protected. We do not store any sensitive card information on our servers.</p>
        </div>
      </div>
    </div>
  </div>
</div>







<div class="container my-3">
  <div class="cms-e-section" style="background-color: #000; color: #fff; padding: 20px; border-radius: 8px;">
    <div class="cl-group cl-group-box mb-2">
      <div role="button" data-bs-toggle="collapse" data-bs-target="#collapse-3" aria-expanded="false" aria-controls="collapse-3" class="collapsed d-flex justify-content-between align-items-center" style="cursor: pointer; padding: 15px; border: 1px solid #444; border-radius: 5px; background-color: #111;">
        <div class="d-flex align-items-center position-relative">
          <div class="cl-group-title m-0">
            <h3 class="h5 m-0" style="color: #fff;">What if I don’t receive a confirmation email?</h3>
          </div>
        </div>
        <div class="cl-group-icon d-flex cl-group-icon-sm" style="color: rgb(13, 110, 253);">
          <i class="bi bi-chevron-up"></i>
          <i class="bi bi-chevron-down"></i>
        </div>
      </div>
    </div>
    <div id="collapse-3" class="collapse">
      <div class="cl-group cl-group-box mt-2" style="padding: 15px; border: 1px solid #444; border-radius: 5px; background-color: #111;">
        <div class="cl-group-description">
          <p style="color: #ccc;"> If you don’t receive a confirmation email within a few minutes of booking, please check your spam/junk folder. If it's not there, you can also view your booking details in your account under “My Bookings” or contact our support team for assistance.</p>
        </div>
      </div>
    </div>
  </div>
</div>




<div class="container my-3">
  <div class="cms-e-section" style="background-color: #000; color: #fff; padding: 20px; border-radius: 8px;">
    <div class="cl-group cl-group-box mb-2">
      <div role="button" data-bs-toggle="collapse" data-bs-target="#collapse-3" aria-expanded="false" aria-controls="collapse-3" class="collapsed d-flex justify-content-between align-items-center" style="cursor: pointer; padding: 15px; border: 1px solid #444; border-radius: 5px; background-color: #111;">
        <div class="d-flex align-items-center position-relative">
          <div class="cl-group-title m-0">
            <h3 class="h5 m-0" style="color: #fff;">Can I book parking for multiple days?</h3>
          </div>
        </div>
        <div class="cl-group-icon d-flex cl-group-icon-sm" style="color: rgb(13, 110, 253);">
          <i class="bi bi-chevron-up"></i>
          <i class="bi bi-chevron-down"></i>
        </div>
      </div>
    </div>
    <div id="collapse-3" class="collapse">
      <div class="cl-group cl-group-box mt-2" style="padding: 15px; border: 1px solid #444; border-radius: 5px; background-color: #111;">
        <div class="cl-group-description">
          <p style="color: #ccc;">Yes, you can reserve a parking spot for as many days as needed. Simply select your desired entry and exit dates and times during the booking process.

</p>
        </div>
      </div>
    </div>
  </div>
</div>



<div class="container my-3">
  <div class="cms-e-section" style="background-color: #000; color: #fff; padding: 20px; border-radius: 8px;">
    <div class="cl-group cl-group-box mb-2">
      <div role="button" data-bs-toggle="collapse" data-bs-target="#collapse-3" aria-expanded="false" aria-controls="collapse-3" class="collapsed d-flex justify-content-between align-items-center" style="cursor: pointer; padding: 15px; border: 1px solid #444; border-radius: 5px; background-color: #111;">
        <div class="d-flex align-items-center position-relative">
          <div class="cl-group-title m-0">
            <h3 class="h5 m-0" style="color: #fff;"> Do I need to print my booking confirmation?</h3>
          </div>
        </div>
        <div class="cl-group-icon d-flex cl-group-icon-sm" style="color: rgb(13, 110, 253);">
          <i class="bi bi-chevron-up"></i>
          <i class="bi bi-chevron-down"></i>
        </div>
      </div>
    </div>
    <div id="collapse-3" class="collapse">
      <div class="cl-group cl-group-box mt-2" style="padding: 15px; border: 1px solid #444; border-radius: 5px; background-color: #111;">
        <div class="cl-group-description">
          <p style="color: #ccc;">No, printing is not necessary. You can simply show your reference code or confirmation email on your phone when arriving at the parking location.</p>
        </div>
      </div>
    </div>
  </div>
</div>








<div class="container my-5" style="background-color: #f8f9fa; padding: 40px; border-radius: 10px;">
  <div class="row">
    <div class="col-md-12">
    <div class="cl-group-ribbon p-4 d-flex flex-wrap justify-content-center align-items-center gap-3">
    <div data-blockid="776" class="text-center"><h3 class="cms-e-element h4 mb-0"><span class="wc-editable wc-element" data-model="pjBlockElement" data-field="text" data-type="text" data-foreign_id="776">IF YOU HAVE ANY QUESTIONS FEEL FREE TO CONTACT US!</span></h3></div>

		<div data-blockid="777">
      <a href="contact-us.php" class="btn cms-e-element btn-primary btn-lg hvr-glow" target="_self">
        <span class="wc-editable wc-element" data-model="pjBlockElement" data-field="text" data-type="action" data-foreign_id="777">Contact Us</span>
      </a>
    </div>
	</div>
  </div>
  </div>
  </div>
</div> 



  <footer style="background-color: rgb(73, 74, 79); color: white; padding: 40px 60px; width: 100%;">
  <div class="container-fluid">
    <div class="row d-flex justify-content-between">
      <!-- Left Section -->
      <div class="col-md-4 mb-3">
        <h2 style="font-size: 20px; margin-bottom: 15px;">SMARTPARK</h2>
        <p style="color: #e0e0e0; line-height: 1.6; font-size: 18px;">
          Safe, Convenient, and Affordable Parking –<br />
          your car's home away from home!
        </p>
      </div>

      <!-- Middle Section -->
      <div class="col-md-4 mb-3">
        <ul style="list-style: none; padding: 0; font-size: 18px;">
          <li style="margin-bottom: 10px;"><a href="index.php" style="color: white; text-decoration: none;">Home</a></li>
          <li style="margin-bottom: 10px;"><a href="book-now.php" style="color: white; text-decoration: none;">Book now</a></li>
          <li style="margin-bottom: 10px;"><a href="locations.php" style="color: white; text-decoration: none;">Locations</a></li>
          <li><a href="terms.php" style="color: white; text-decoration: none;">Terms</a></li>
        </ul>
      </div>

      <!-- Right Section -->
      <div class="col-md-4 mb-3">
        <div style="font-size: 18px;">
          <div style="margin-bottom: 15px;">
            <a href="#"><img src="https://cdn-icons-png.flaticon.com/24/733/733547.png" alt="Facebook" style="margin-right: 10px;" /></a>
            <a href="#"><img src="https://cdn-icons-png.flaticon.com/24/145/145807.png" alt="LinkedIn" style="margin-right: 10px;" /></a>
            <a href="#"><img src="https://cdn-icons-png.flaticon.com/24/2111/2111463.png" alt="Instagram" style="margin-right: 10px;" /></a>
          </div>
          <div style="color: rgb(242, 138, 35); margin-bottom: 8px;">📞 01462555</div>
          <div style="color: rgb(242, 138, 35); margin-bottom: 8px;">✉️ contact@carparking.com</div>
          <div style="color: rgb(242, 138, 35);">💬 70762555</div>
        </div>
      </div>
    </div>
  </div>
</footer>


<!--  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>  -->
</body>

</html>


