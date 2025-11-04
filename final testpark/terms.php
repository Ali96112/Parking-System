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
        <h1 style="font-size: 64px; font-weight: bold;">TERMS</h1>
        <p style="font-size: 24px;">Read our parking terms & conditions.</p>
    </div>
</div> 
<div class="container mt-5">
    <div class="row">
        <div class="col-lg-12">
            <div class="cl-group cms-e-section">

                <div class="cl-group-body">
                    <div class="cl-group-description">
                        <div data-blockid="513"><div class="cms-e-element"><div class="wc-editable wc-element" data-model="pjBlockElement" data-field="text" data-type="textarea" data-foreign_id="513"><p><b>Acceptance of Terms:</b> By using the parking facilities at [Parking Lot Name], you agree to be bound by these terms and conditions. If you do not agree to these terms, please do not park at our facilities.
</p><p><b>Payment Terms:</b> All fees for parking must be paid in advance. Acceptable forms of payment include credit/debit cards and online payment platforms such as PayPal.
</p><p><b>Time Limits:</b> The maximum time limit for parking is clearly indicated in the parking area. Overstaying the time limit may result in additional fees.
</p><p><b>Security: </b>[Parking Lot Name] is monitored by security personnel and equipped with surveillance cameras for added security. However, we are not responsible for any loss or damage to your vehicle while it is parked in our facilities.
</p><p><b>Handicap Accessible Parking:</b> Handicap accessible parking spaces are available for our patrons with disabilities. These spaces are reserved for vehicles with valid handicap parking permits.
</p><p><b>Commercial Vehicles:</b> Commercial vehicles are allowed in the parking lot, but there may be restrictions on the size and type of commercial vehicle, and additional fees may apply.
</p><p><b>Lost Tickets:</b> If you lose your parking ticket, you may be required to pay an administrative fee or provide personal identification.
</p><p><b>Damaged Vehicles:</b> If your vehicle is damaged while parked in our facilities, please report the incident to the parking attendant immediately. We will investigate the matter and take appropriate action.
</p><p><b>Changes to Terms and Conditions:</b> [Parking Lot Name] reserves the right to change these terms and conditions at any time without prior notice. Your continued use of our facilities constitutes your acceptance of any changes to these terms.
</p><p><b>Limitation of Liability:</b> [Parking Lot Name] is not responsible for any indirect, incidental, or consequential damages arising from your use of our parking facilities.
</p><p><b>Governing Law:</b> These terms and conditions are governed by and construed in accordance with the laws of the state of [insert state or country].
</p><p>By using the parking facilities at [Parking Lot Name], you acknowledge that you have read, understand, and agree to be bound by these terms and conditions.</p><p>
</p><p>
</p><p>
</p><p>
</p><p>
</p><p>
</p><p>
</p><p>
</p><p>
</p><p>
</p></div></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'partials/footer.php'; ?>
