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
        <h1 style="font-size: 64px; font-weight: bold;">PRICES</h1>
        <p style="font-size: 24px;">Review our car parking rates.</p>
    </div>
</div>


    <div class="container mt-5">
        <div class="row m-auto justify-content-center">
            <div class="col-8">
                <div class="accordion" id="accordionPanelsStayOpenExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="panelsStayOpen-headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true" aria-controls="panelsStayOpen-collapseOne">
                                <strong>BEIRUT INTERNATIONAL AIRPORT</strong>
                            </button>
                        </h2>
                        <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-headingOne">
                            <div class="accordion-body">
                                <div class="row m-auto">

                                    <div class="col-4">
                                        <h5>Covered</h5>
                                    </div>
                                    <div class="col-4">
                                        <p>Regular price</p>
                                    </div>
                                    <div class="col-4">
                                        <h5>$ 10.00 per day</h5>
                                    </div>
                                    <hr>

                                    <div class="col-4">
                                        <h5>Outside</h5>
                                    </div>
                                    <div class="col-4">
                                        <p>Regular price</p>
                                    </div>
                                    <div class="col-4">
                                        <h5>$ 15.00 per day</h5>
                                    </div>
                                    <hr>

                                    <div class="col-4">
                                        <h5>Van</h5>
                                    </div>
                                    <div class="col-4">
                                        <p>Regular price</p>
                                    </div>
                                    <div class="col-4">
                                        <h5>$ 20.00 per day</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="panelsStayOpen-headingTwo">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseTwo" aria-expanded="false" aria-controls="panelsStayOpen-collapseTwo">
                                <strong>BEIRUT DOWNTOWN</strong>
                            </button>
                        </h2>
                        <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-headingTwo">
                            <div class="accordion-body">
                                <div class="row m-auto">
                                    <div class="col-4">
                                        <h5>Covered</h5>
                                    </div>
                                    <div class="col-4">
                                        <p>Regular price</p>
                                    </div>
                                    <div class="col-4">
                                        <h5>$ 15.00 per day</h5>
                                    </div>
                                    <hr>

                                    <div class="col-4">
                                        <h5>Outside</h5>
                                    </div>
                                    <div class="col-4">
                                        <p>Regular price</p>
                                    </div>
                                    <div class="col-4">
                                        <h5>$ 10.00 per day</h5>
                                    </div>
                                    <hr>

                                    <div class="col-4">
                                        <h5>Van</h5>
                                    </div>
                                    <div class="col-4">
                                        <p>Regular price</p>
                                    </div>
                                    <div class="col-4">
                                        <h5>$ 25.00 per day</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="panelsStayOpen-headingTwo">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseTwo" aria-expanded="false" aria-controls="panelsStayOpen-collapseTwo">
                                <strong>MALL</strong>
                            </button>
                        </h2>
                        <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-headingTwo">
                            <div class="accordion-body">
                                <div class="row m-auto">
                                    <div class="col-4">
                                        <h5>Covered</h5>
                                    </div>
                                    <div class="col-4">
                                        <p>Regular price</p>
                                    </div>
                                    <div class="col-4">
                                        <h5>$ 15.00 per day</h5>
                                    </div>
                                    <hr>

                                    <div class="col-4">
                                        <h5>Outside</h5>
                                    </div>
                                    <div class="col-4">
                                        <p>Regular price</p>
                                    </div>
                                    <div class="col-4">
                                        <h5>$ 10.00 per day</h5>
                                    </div>
                                    <hr>

                                    <div class="col-4">
                                        <h5>Van</h5>
                                    </div>
                                    <div class="col-4">
                                        <p>Regular price</p>
                                    </div>
                                    <div class="col-4">
                                        <h5>$ 25.00 per day</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="panelsStayOpen-headingTwo">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseTwo" aria-expanded="false" aria-controls="panelsStayOpen-collapseTwo">
                                <strong>STADIUM</strong>
                            </button>
                        </h2>
                        <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-headingTwo">
                            <div class="accordion-body">
                                <div class="row m-auto">
                                    <div class="col-4">
                                        <h5>Covered</h5>
                                    </div>
                                    <div class="col-4">
                                        <p>Regular price</p>
                                    </div>
                                    <div class="col-4">
                                        <h5>$ 15.00 per day</h5>
                                    </div>
                                    <hr>

                                    <div class="col-4">
                                        <h5>Outside</h5>
                                    </div>
                                    <div class="col-4">
                                        <p>Regular price</p>
                                    </div>
                                    <div class="col-4">
                                        <h5>$ 10.00 per day</h5>
                                    </div>
                                    <hr>

                                    <div class="col-4">
                                        <h5>Van</h5>
                                    </div>
                                    <div class="col-4">
                                        <p>Regular price</p>
                                    </div>
                                    <div class="col-4">
                                        <h5>$ 25.00 per day</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                
                </div>
            </div>
        </div>
    </div>

    <?php require_once 'partials/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/index.js"></script>
</body>

</html>