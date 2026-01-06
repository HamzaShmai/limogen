<?php
session_start();
// Get the number of items in the cart (count cart items stored in the session)
$cartItemCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LimoGen - Services </title>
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
                        <!-- User Icon for Logged-in Users -->
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <div class="user-icon" style="margin-left: 20px;">
                                <a href="dashboard.php" style="color: #333; font-size: 20px;">
                                    <i class="fa-solid fa-user"></i>
                                </a>
                            </div>
                        <?php endif; ?>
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
                    <h1 class="wow fadeInUp" data-wow-delay=".3s"> Our Services</h1>
                </div>
                <!-- ... breadcrumb items ... -->
            </div>
        </div>
    </div>

    <!-- Services Form Section -->
  <section class="pp-offer-section fix section-bg yud ik ">
            <div class="container">
                <div class="row g-4">
                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                        <div class="pp-offer-box-item mt-0">
                            <div class="pp-offer-icon">
                                <img src="assets/img/home-1/icon/01.svg" alt="img">
                            </div>
                            <div class="pp-offer-content">
                                <h3>
                                   Website & Funnel Integration
                                </h3>
                                <p>
                                    We connect your CRM with any website, landing page, or booking form. All inquiries, quotes, and requests are automatically captured inside the CRM without manual work. 
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                        <div class="pp-offer-box-item mt-0">
                            <div class="pp-offer-icon">
                                <img src="assets/img/home-1/icon/02.svg" alt="img">
                            </div>
                            <div class="pp-offer-content">
                                <h3>
                                  Omnichannel Lead Collection
                                </h3>
                                <p>
                                    Leads from website forms, WhatsApp, social media, emails, calls, and ads are unified into a single CRM inbox. Your team sees every inquiry in real time and never misses a customer.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".7s" style="visibility: visible; animation-delay: 0.7s; animation-name: fadeInUp;">
                        <div class="pp-offer-box-item mt-0">
                            <div class="pp-offer-icon">
                                <img src="assets/img/home-1/icon/03.svg" alt="img">
                            </div>
                            <div class="pp-offer-content">
                                <h3>
                                    Smart Lead Assignment
                                </h3>
                                <p>
                                    Incoming leads are automatically routed to the right agent based on location, service type, or availability. This removes confusion, speeds up response time, and ensures each inquiry is handled by the right person.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                        <div class="pp-offer-box-item mt-0">
                            <div class="pp-offer-icon">
                                <img src="assets/img/home-1/icon/01.svg" alt="img">
                            </div>
                            <div class="pp-offer-content">
                                <h3>
                                   Automated Follow-up System
                                </h3>
                                <p>
                                    We set up automated WhatsApp, SMS, and email follow-ups for new, pending, and inactive leads. The system continuously engages prospects while your team focuses on closing deals and bookings.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                        <div class="pp-offer-box-item mt-0">
                            <div class="pp-offer-icon">
                                <img src="assets/img/home-1/icon/02.svg" alt="img">
                            </div>
                            <div class="pp-offer-content">
                                <h3>
                                   Quote & Booking Automation
                                </h3>
                                <p>
                                   The entire process from inquiry to booking is automated inside the CRM. Quotes, confirmations, reminders, and status updates are handled smoothly to deliver a professional and consistent customer experience.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".7s" style="visibility: visible; animation-delay: 0.7s; animation-name: fadeInUp;">
                        <div class="pp-offer-box-item mt-0">
                            <div class="pp-offer-icon">
                                <img src="assets/img/home-1/icon/03.svg" alt="img">
                            </div>
                            <div class="pp-offer-content">
                                <h3>
                                  Reporting & Performance Insights
                                </h3>
                                <p>
                                    Track lead sources, response times, agent performance, and conversions through a clear dashboard. This helps you understand what works, improve sales efficiency, and scale your transport business with data.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


<section class="pp-feature-section-2 section-padding fix bg-cover" style="background-image: url(assets/img/inner-page/breadcrumb2.png);">
            <div class="container">
                <div class="pp-feature-wrapper-2">
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-6">
                            <div class="pp-feature-content">
                                <div class="pp-section-title mb-0">
                                    <span class="pp-sub-title text-white pp-style-border wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">Live lead visibility</span>
                                    <h2 class="text-white wow fadeInUp" data-wow-delay=".3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
                                       Centralized Lead Management Dashboard
                                    </h2>
                                </div>
                                <p class="pp-text wow fadeInUp" data-wow-delay=".5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                                    All your transport business leads are managed from one powerful dashboard. Website inquiries, WhatsApp messages, calls, and ad leads appear instantly in a single view, giving your team full control and visibility over every opportunity.

Track lead status, response time, and agent activity in real time. With a clear pipeline and smart filters, your team can prioritize hot leads, follow up faster, and close more bookings without confusion.
                                </p>
                                <a href="contact.php" class="pp-theme-btn wow fadeInUp" data-wow-delay=".3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">Discover More <i class="fa-solid fa-arrow-right-long"></i></a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="pp-feature-image">
                                <img src="assets/img/home-1/hero/LEADS.png" alt="img" class="wow img-custom-anim-right" data-wow-duration="1.3s" data-wow-delay="0.3s" style="visibility: visible; animation-duration: 1.3s; animation-delay: 0.3s; animation-name: img-anim-right;">
                                <div class="pp-feature-image-2 float-bob-y">
                                    <img src="assets/img/home-1/feature/01.jpg" alt="img">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
          <section class="pp-cta-section section-padding fix theme-bg yud">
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
                                    <a href="services.php">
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
                console.error('Failed to load meanmenu');
            });
    }
    
    // Form validation
    $(document).ready(function() {
        $('#contactForm').submit(function(e) {
            let isValid = true;
            $(this).find('input[required], textarea[required]').each(function() {
                if ($(this).val().trim() === '') {
                    isValid = false;
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    });
    </script>
</body>
</html>
