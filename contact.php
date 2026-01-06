<?php

// print_r($_POST);

$first_name = $_POST['$first_name'] ?? '';
$destination = $_POST['destination'] ?? '';
$service_type = $_POST['service-type'] ?? '';
$service_length = $_POST['service_length'] ?? '5';
$passengers = $_POST['passengers'] ?? '20';
$pickup_date = $_POST['pickup-date'] ?? date('Y-m-d');
$vehicles = array();
session_start();
// Get the number of items in the cart (count cart items stored in the session)
$cartItemCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
// $devUrl = 'http://localhost/suitecrm7/index.php?entryPoint=CustomEntryPoint';
$prodUrl = 'https://zabrin.xyz/limogen/index.php?entryPoint=CustomEntryPoint';
if(isset($_POST) && !empty($_POST)){
$data['action'] = "get_vehicles";
$api_url = $prodUrl;
$curl = curl_init($api_url);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_HEADER, false);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
$response = curl_exec($curl);
curl_close($curl);
// print_r($response);
$vehicles =  json_decode($response, true);

// print_r($vehicles);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LimoGen - Contact Us</title>
    <!-- All your CSS links here -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/meanmenu.css">
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  
</head>
<body>

 <div id="preloader" class="preloader">
        <div class="animation-preloader">
            <div class="spinner">
            </div>
            <div class="txt-loading">
                <span data-text-preloader="L" class="letters-loading">
                        L
                    </span>
                <span data-text-preloader="I" class="letters-loading">
                        I
                    </span>
                <span data-text-preloader="M" class="letters-loading">
                        M
                    </span>
                <span data-text-preloader="O" class="letters-loading">
                        O
                    </span>
                <span data-text-preloader="G" class="letters-loading">
                        G
                    </span>
                <span data-text-preloader="E" class="letters-loading">
                        E
                    </span>
                    <span data-text-preloader="N" class="letters-loading">
                        N
                    </span>
            </div>
            <p class="text-center">Loading</p>
        </div>
        <div class="loader">
            <div class="row">
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- pp Back To Top Start -->
    <button id="pp-back-top" class="pp-back-to-top show">
           <i class="fa-solid fa-arrow-up"></i>
        </button>

    <!-- pp MouseCursor Start -->
    <div class="mouseCursor cursor-outer"></div>
    <div class="mouseCursor cursor-inner"></div>

    <!-- Offcanvas Area Start -->
     <div class="fix-area">
        <div class="fix-area">
        <div class="offcanvas__info">
            <div class="offcanvas__wrapper">
                <div class="offcanvas__content">
                    <div class="offcanvas__top mb-5 d-flex justify-content-between align-items-center">
                        <div class="offcanvas__logo">
                            <a href="index.php">
                                    <img src="assets/img/logo/logo.png" alt="logo-img" style="height: 45px;">
                                </a>
                        </div>
                        <div class="offcanvas__close">
                            <button>
                                <i class="fas fa-times"></i>
                                </button>
                        </div>
                    </div>
                    <p class="text d-none d-xl-block">
                        Run Your Entire Rental Business
with Limogen
                    </p>
                    <div class="mobile-menu fix mb-3"></div>
                    <div class="offcanvas__contact">
                        <h4>Contact Info</h4>
                        <ul>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon">
                                    <i class="fal fa-map-marker-alt"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a target="_blank" href="#">The Mall of Faisalabad</a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="fal fa-envelope"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a href="mailto:info@example.com"><span class="mailto:info@example.com">shmai.com@gmail.com</span></a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="fal fa-clock"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a target="_blank" href="#">Mod-friday, 09am -05pm</a>
                                </div>
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="offcanvas__contact-icon mr-15">
                                    <i class="far fa-phone"></i>
                                </div>
                                <div class="offcanvas__contact-text">
                                    <a href="tel:+11002345909">+92-3009669339</a>
                                </div>
                            </li>
                        </ul>
                        <div class="header-button mt-4">

                        </div>
                        <a href="event-details.html" class="pp-theme-btn">
                                <span class="pp-icon-btn"><i class="icon-icon-1"></i></span>
                                <span class="pp-text-btn">
                                    <span class="pp-text-2">UPCOMMING EVENT</span>
                                </span>
                            </a>
                        <div class="social-icon d-flex align-items-center">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-x-twitter"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <div class="offcanvas__overlay"></div>

    <!-- Header Section Start -->
  <header id="header-sticky" class="header-1 header-2">
        <div class="container-fluid">
            <div class="mega-menu-wrapper">
                <div class="header-main style-1">
                    <div class="logo">
                        <a href="index.php" class="header-logo">
                                <img src="assets/img/logo/logo.png" alt="logo-img">
                            </a>
                        <a href="index.php" class="header-logo-2">
                                <img src="assets/img/logo/logo.png" alt="logo-img">
                            </a>
                    </div>
                    <div class="mean__menu-wrapper">
                        <div class="main-menu">
                            <div class="mean-push"></div><nav id="mobile-menu" style="display: none;">
                                <ul>
                                    <li class="has-dropdown active menu-thumb">
                                        <a href="index.php">
                                                Home 
                                            </a>
                               
                                    </li>
                                    <li class="has-dropdown active d-xl-none">
                                        <a href="index.php" class="border-none">
                                            Home
                                            </a>
                                       
                                    </li>
                                    <li>
                                        <a href="about.php">
                                            About Us
                                            </a>
                                     
                                    </li>
                                    <li>
                                        <a href="services.php">
                                            Services
                                            </a>
                                     
                                    </li>
                                       <li>
                                        <a href="demo-video.php">
                                            Demo / Video
                                            </a>
                                      
                                    </li>
                                    <li>
                                        <a href="pricing.php">
                                            Pricing
                                            </a>
                                       
                                    </li>
                                   
                                 
                                    <li>
                                        <a href="contact.php">Contact Us</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="header-right d-flex justify-content-end align-items-center">
                        <!-- Cart Icon with dynamic cart count -->
                        <div class="cart-icon">
                            <a href="cart.php">
                                <i class="fa-solid fa-cart-shopping"></i> <!-- Cart icon image -->
                                <span class="cart-count"><?php echo $cartItemCount; ?></span> <!-- Dynamic cart count -->
                            </a>
                        </div>
                        <a href="contact.php" class="pp-theme-btn">
                                Get a quote <i class="fa-solid fa-arrow-right-long"></i>
                            </a>
                        <div class="header__hamburger d-xl-none my-auto">
                            <div class="sidebar__toggle">
                                <div class="header-bar style-1">
                                    <span></span>
                                    <span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Breadcrumb Section -->
    <div class="pp-breadcrumb-wrapper fix bg-cover" style="background-image: url(assets/img/inner-page/breadcrumb2.png);">
        <div class="container">
            <div class="pp-page-heading">
                <div class="pp-breadcrumb-sub-title">
                    <h1 class="wow fadeInUp" data-wow-delay=".3s">Contact Us</h1>
                </div>
                <!-- ... breadcrumb items ... -->
            </div>
        </div>
    </div>

    <!-- Contact Form Section -->
   <section class="pp-contact-section section-padding fix">
            <div class="container">
                <div class="pp-contact-wrapper">
                    <div class="row g-4">
                        <div class="col-lg-5">
                            <div class="pp-contact-box-item">
                                <h3>
                                    Contact Informatlon
                                </h3>
                                <div class="pp-contact-item">
                                    <div class="pp-icon">
                                        <i class="fa-regular fa-location-dot"></i>
                                    </div>
                                    <div class="pp-content">
                                        <h4>Our Address</h4>
                                        <p>
                                            
The Mall of Faisalabad
                                        </p>
                                    </div>
                                </div>
                                <div class="pp-contact-item">
                                    <div class="pp-icon">
                                        <i class="fa-regular fa-phone-volume"></i>
                                    </div>
                                    <div class="pp-content">
                                        <h4>Contact Number</h4>
                                        <p>
                                            <a href="tel:+92 300 9669339">+92 300 9669339</a>
                                        </p>
                                    </div>
                                </div>
                                <div class="pp-contact-item mb-0">
                                    <div class="pp-icon">
                                        <i class="fa-regular fa-envelope"></i>
                                    </div>
                                    <div class="pp-content">
                                        <h4>Email Us</h4>
                                        <p>
                                            <a href="mailto: shmai.com@gmail.com">
                                                shmai.com@gmail.com
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7 ">
                          
                            <div id="quotePopup" class="popup-modal">
    <div class="popup-content">
        <span class="close-btn"></span>
        <h3><br><span id="popupVehicleName"></span></h3>
        <form id="quoteForm">
            <label for="firstName">First Name:</label>
            <input type="text" id="firstName" name="first_name" required>
            
            <label for="lastName">Last Name:</label>
            <input type="text" id="lastName" name="last_name" required>
            
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            
            <label for="phone">Phone:</label>
            <input type="tel" id="phone" name="phone" required>

           <input type="hidden" name="pickup" value="<?php echo $pickup ?>" />
           <input type="hidden" name="destination" value="<?php echo $destination ?>" />
           <input type="hidden" name="service_type" value="<?php echo $service_type ?>" />
           <input type="hidden" name="passengers" value="<?php echo $passengers ?>" />
           <input type="hidden" name="pickup_date" value="<?php echo $pickup_date ?>" />
           <input type="hidden" name="service_length" value="<?php echo $service_length ?>" />
            
            <button type="submit">Submit Quote Request</button>
        </form>
        <div id="popupMessage"></div>
    </div>
</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
          <section class="pp-cta-section section-padding fix theme-bg">
        <div class="top-shape">
            <img src="assets/img/home-1/cta/bg.png" alt="img">
        </div>
        <div class="container">
            <div class="pp-cta-wrapper">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-6">
                        <div class="pp-cta-image">
                            <img src="assets/img/home-1/cta/cta-1.jpg" alt="img" class="wow img-custom-anim-top" data-wow-duration="1.3s" data-wow-delay="0.3s">
                            <div class="pp-cta-image-2">
                                <!-- <img src="assets/img/home-1/cta/cta-2.jpg" alt="img" class="wow img-custom-anim-right" data-wow-duration="1.3s" data-wow-delay="0.3s"> -->
                            </div>
                            <div class="pp-shape float-bob-y">
                                <!-- <img src="assets/img/home-1/ctaABOUT US/shape-1.jpg" alt="img"> -->
                            </div>
                            <div class="pp-shape-2 float-bob-y">
                                <!-- <img src="assets/img/home-1/cta/shape-2.jpg" alt="img"> -->
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="pp-cta-content">
                            <h2 class="wow fadeInUp" data-wow-delay=".3s">
                                Want Marketing That Works for Your App?
                            </h2>
                            <p class="wow fadeInUp" data-wow-delay=".5s">
                                In vestibulum dui a odio pharetra, nec accumsan sapien consectetur. Pellentesque magna risus, volutpat a vestibulum ut, tempus et quam.
                            </p>
                            <div class="pp-cta-button">
                                <a href="contact.php" class="pp-theme-btn wow fadeInUp" data-wow-delay=".3s">Get Started <i class="fa-solid fa-arrow-right-long"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pp Footer Section Start -->
    <footer class="pp-footer-section section-bg-2">
        <div class="top-shape">
            <img src="assets/img/home-1/bg-shape.png" alt="img">
        </div>
        <div class="container">
            <div class="pp-footer-widget-wrapper">
                <div class="row justify-content-between">
                    <div class="col-xl-5 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                        <div class="pp-footer-widget-items">
                            <div class="pp-widget-head">
                                <a href="index.php" class="pp-footer-logo">
                                        <img src="assets/img/logo/white-logo.png" alt="img">
                                    </a>
                            </div>
                            <div class="pp-footer-content">
                                <p>
                                   Manage your fleet, bookings, customers, and operations from one powerful dashboard. LimoGen helps car rental businesses run smoother, grow faster, and deliver a premium travel experience.
                                </p>
                                <div class="social-icon d-flex align-items-center">
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-4 col-md-6 col-sm-6 ps-lg-5 wow fadeInUp" data-wow-delay=".4s">
                        <div class="pp-footer-widget-items">
                            <div class="pp-widget-head">
                                <h3>Quick Links</h3>
                            </div>
                            <ul class="pp-list-area">
                                <li>
                                    <a href="index.php">
                                            Home
                                        </a>
                                </li>
                                <li>
                                    <a href="contact.php">
                                            How It Works
                                        </a>
                                </li>
                                <li>
                                    <a href="contact.php">
                                            Features
                                        </a>
                                </li>
                                <li>
                                    <a href="pricing.php">
                                           Pricing
                                        </a>
                                </li>
                                <li>
                                    <a href="service.php">
Problem/Solution                                        </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-2 col-lg-4 col-md-6 col-sm-6 ps-lg-5 wow fadeInUp" data-wow-delay=".6s">
                        <div class="pp-footer-widget-items">
                            <div class="pp-widget-head">
                                <h3>Company</h3>
                            </div>
                            <ul class="pp-list-area">
                                <li>
                                    <a href="contact.php">
                                            Overview
                                        </a>
                                </li>
                                <li>
                                    <a href="contact.php">
                                            Solutions
                                        </a>
                                </li>
                                <li>
                                    <a href="contact.php">
                                          Tutorials
                                        </a>
                                </li>
                                <li>
                                    <a href="contact.php">
                                           Contact Us
                                        </a>
                                </li>
                                <li>
                                    <a href="contact.php">
                                            Partners
                                        </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 ps-lg-2 wow fadeInUp" data-wow-delay=".8s">
                        <div class="pp-footer-widget-items">
                            <div class="pp-widget-head">
                                <h3>Ready to Get Started?</h3>
                            </div>
                            <div class="pp-contact-info">
                                <div class="pp-icon">
                                    <i class="fa-regular fa-envelope"></i>
                                </div>
                                <div class="pp-content">
                                    <h6>
                                        <a href="mailto:shmai.com@gmail.com">
                                                shmai.com@gmail.com
                                            </a> <br>
                                        <a href="mailto:shmai.com@gmail.com">
                                            shmai.com@gmail.com
                                            </a>
                                    </h6>
                                </div>
                            </div>
                            <div class="pp-contact-info mb-0">
                                <div class="pp-icon">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <div class="pp-content">
                                    <h6>
                                        <a href="tel:+88012365478900">+92 300 9669339 </a> <br>
                                         <a href="tel:+001652069800">  +92 300 9669339</a>
                                    </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom3">
            <div class="container">
                <div class="pp-footer-bottom-wrapper">
                    <p class="wow fadeInUp" data-wow-delay=".3s">Copyright© 2025 <b>Shmai</b> All Right Reserved</p>
                    <ul class="pp-footer-list wow fadeInUp" data-wow-delay=".5s">
                        <li>
                            <a href="contact.php">Terms & Conditions</a>
                        </li>
                        <li>
                            <a href="contact.php">Privacy Policy</a>
                        </li>
                    
                    </ul>
                </div>
            </div>
        </div>
    </footer>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkboxes = document.querySelectorAll('.vehicle-filter');
        const cards = document.querySelectorAll('.card');

        function filterVehicles() {
            const selectedCategories = Array.from(checkboxes)
                .filter(checkbox => checkbox.checked)
                .map(checkbox => checkbox.value.toLowerCase());

            cards.forEach(card => {
                const cardCategory = card.getAttribute('data-category').toLowerCase();
                if (selectedCategories.length === 0 || selectedCategories.includes(cardCategory)) {
                    card.style.display = 'block';  // Show matching or all if none selected
                } else {
                    card.style.display = 'none';  // Hide non-matching
                }
            });
        }

        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', filterVehicles);
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const popup = document.getElementById('quotePopup');
        const closeBtn = document.querySelector('.close-btn');
        const quoteForm = document.getElementById('quoteForm');
        const vehicleNameSpan = document.getElementById('popupVehicleName');
        const messageDiv = document.getElementById('popupMessage');
        let currentVehicle = {};

        // Open popup and populate with vehicle data
        document.querySelectorAll('.round').forEach(button => {
            button.addEventListener('click', function() {
                currentVehicle = {
                    id: this.getAttribute('data-vehicle-id'),
                    name: this.getAttribute('data-vehicle-name'),
                    category: this.getAttribute('data-vehicle-category')
                };
                vehicleNameSpan.textContent = currentVehicle.name;
                messageDiv.textContent = '';
                popup.style.display = 'flex';
            });
        });

        // Close popup
        closeBtn.addEventListener('click', () => popup.style.display = 'none');
        window.addEventListener('click', (e) => { if (e.target === popup) popup.style.display = 'none'; });

        // Handle form submission and AJAX
        // quoteForm.addEventListener('submit', function(e) {
        //     e.preventDefault();
        //     const formData = new FormData(this);
        //     formData.append('vehicle_id', currentVehicle.id);
        //     formData.append('vehicle_name', currentVehicle.name);
        //     formData.append('vehicle_category', currentVehicle.category);
        //     formData.append('action', 'submit_quote');  // Or match your API's expected action

        //     fetch('http://localhost/suitecrm7/index.php?entryPoint=CustomEntryPoint', {
        //         method: 'POST',
        //         body: formData
        //     })
        //     .then(response => response.json())
        //     .then(data => {
        //         messageDiv.textContent = 'Quote request submitted successfully!';
        //         messageDiv.style.color = 'green';
        //         quoteForm.reset();
        //         setTimeout(() => popup.style.display = 'none', 2000);
        //     })
        //     .catch(error => {
        //         console.error(error);
        //         messageDiv.textContent = 'Error submitting request. Please try again.';
        //         messageDiv.style.color = 'red';
        //     });
        // });
        // Handle form submission and AJAX
quoteForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const submitButton = this.querySelector('button[type="submit"]');
    const originalText = submitButton.textContent;

    // Show loader
    submitButton.disabled = true;
    submitButton.textContent = 'Submitting...';
    // Optional: Add spinner if CSS is added
    // submitButton.innerHTML = 'Submitting... <span class="spinner"></span>';

    const formData = new FormData(this);
    formData.append('vehicle_id', currentVehicle.id);
    formData.append('action', 'save_lead');  // Or match your API's expected action

    fetch('https://zabrin.xyz/limogen/index.php?entryPoint=CustomEntryPoint', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        // Hide loader and show success
        submitButton.disabled = false;
        submitButton.textContent = originalText;
        Swal.fire({
            title: 'Success!',
            text: 'Quote request submitted successfully!',
            icon: 'success',
            confirmButtonText: 'OK'
        }).then(() => {
            quoteForm.reset();
            popup.style.display = 'none';
            window.location.reload();
        });
    })
    .catch(error => {
        // Hide loader and show error
        submitButton.disabled = false;
        submitButton.textContent = originalText;
        console.error(error);
        Swal.fire({
            title: 'Error!',
            text: 'Error submitting request. Please try again.',
            icon: 'error',
            confirmButtonText: 'OK'
        });
    });
});
    });
</script>
    <!-- Footer Section (if any) -->

    <!-- JavaScript Files in CORRECT ORDER -->
    
    <!-- 1. jQuery First -->
    <script src="assets/js/jquery-3.7.1.min.js"></script>
    
    <!-- 2. MeanMenu SECOND (THIS IS MISSING!) -->
    <script src="assets/js/jquery.meanmenu.min.js"></script>
    
    <!-- 3. Other jQuery Plugins -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/viewport.jquery.js"></script>
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <script src="assets/js/jquery.waypoints.js"></script>
    <script src="assets/js/jquery.counterup.min.js"></script>
    <script src="assets/js/swiper-bundle.min.js"></script>
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <script src="assets/js/wow.min.js"></script>
    
    <!-- 4. Main.js LAST -->
    <script src="assets/js/main.js"></script>
    
    <!-- Debug Script to Check Loading -->
    <script>
    // Check if meanmenu is loaded
    console.log('jQuery version:', $.fn.jquery);
    console.log('meanmenu loaded:', typeof $.fn.meanmenu);
    
    // Fix if meanmenu still not loaded
    if (typeof $.fn.meanmenu === 'undefined') {
        console.warn('Loading meanmenu from CDN...');
        // Load meanmenu from CDN dynamically
        $.getScript('https://cdnjs.cloudflare.com/ajax/libs/meanmenu/2.0.8/jquery.meanmenu.min.js')
            .done(function() {
                console.log('meanmenu loaded from CDN');
                // Re-initialize meanmenu
                if ($('#mobile-menu').length) {
                    $('#mobile-menu').meanmenu({
                        meanScreenWidth: "991",
                        meanMenuContainer: ".mobile-menu"
                    });
                }
            })
            .fail(function() {
                console.error('Failed to load meanmenu from CDN');
            });
    }
    </script>
</body>
</html>