<?php
session_start();
// Get the number of items in the cart (count cart items stored in the session)
$cartItemCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<!--<< Header Area >>-->

<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Gramentheme">
    <meta name="description" content="Cloudly - Sass And software Html Template">
    <!-- ======== Page title ============ -->
    <title>LimoGen-About us</title>
    <!--<< Favcion >>-->
    <link rel="shortcut icon" href="assets/img/logo/logo">
    <!--<< Bootstrap min.css >>-->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!--<< All Min Css >>-->
    <link rel="stylesheet" href="assets/css/all.min.css">
    <!--<< Animate.css >>-->
    <link rel="stylesheet" href="assets/css/animate.css">
    <!--<< Magnific Popup.css >>-->
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <!--<< MeanMenu.css >>-->
    <link rel="stylesheet" href="assets/css/meanmenu.css">
    <!--<< Swiper Bundle.css >>-->
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
    <!--<< Nice Select.css >>-->
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <!--<< Main.css >>-->
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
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
                                <a href="index.html">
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
                                        <a href="mailto:info@example.com"><span
                                                class="mailto:info@example.com">shmai.com@gmail.com</span></a>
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
                        <a href="index.html" class="header-logo">
                            <img src="assets/img/logo/logo.png" alt="logo-img">
                        </a>
                        <a href="index.html" class="header-logo-2">
                            <img src="assets/img/logo/logo.png" alt="logo-img">
                        </a>
                    </div>
                    <div class="mean__menu-wrapper">
                        <div class="main-menu">
                            <nav id="mobile-menu">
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
    <!-- Pp-Breadcrumb wrapper Start -->
    <div class="pp-breadcrumb-wrapper fix bg-cover"
        style="background-image: url(assets/img/inner-page/breadcrumb2.png);">
        <div class="container">
            <div class="pp-page-heading">
                <div class="pp-breadcrumb-sub-title">
                    <h1 class="wow fadeInUp" data-wow-delay=".3s">About Us</h1>
                </div>
                <ul class="pp-breadcrumb-items wow fadeInUp" data-wow-delay=".5s">
                    <li>
                        <a href="index.php">
                            Home
                        </a>
                    </li>
                    <li>
                        <i class="fa-solid fa-chevron-right"></i>
                    </li>
                    <li>
                        About Us
                    </li>
                </ul>
            </div>
        </div>
    </div>


    <!-- Pp-Brand Section Start -->


    <!-- Pp-About Section Start -->
    <section class="pp-about-section fix gyu">
        <div class="container">
            <div class="pp-about-wrapper">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="about-image">
                            <video autoplay loop muted playsinline style="width:100%; height:auto;">
                                <source src="https://zabrin.xyz/limo//assets/Aboutclips.mp4" type="video/mp4">
                            </video>
                            <!-- <img src="assets/img/home-1/about/limogen process.jpg" alt="img" class="wow img-custom-anim-left" data-wow-duration="1.3s" data-wow-delay="0.3s"> -->
                            <div class="about-image-2">
                                <!-- <img src="assets/img/home-1/about/about-2.jpg" alt="img"> -->
                            </div>
                            <div class="about-shape">
                                <!-- <img src="assets/img/home-1/about/shape-1.png" alt="img"> -->
                            </div>
                            <!--<div class="circle-shape">-->
                            <!--    <img src="assets/img/home-1/about/shape-2.png" alt="img">-->
                            <!--</div>-->
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-content">
                            <div class="pp-section-title mb-0">
                                <span class="pp-sub-title wow fadeInUp">ABOUT US</span>
                                <h2 class="wow fadeInUp" data-wow-delay=".3s">
                                    Where Car Rental Operations Become Effortless
                                </h2>
                            </div>
                            <p class="pp-text wow fadeInUp" data-wow-delay=".5s">
                                LimoGen is a dedicated CRM built for car rental and limousine businesses of all sizes.
                                We created LimoGen to give rental owners a simple way to manage leads, bookings,
                                customers, and revenue—all from one dashboard.

                                Our mission is to help you save time, reduce manual work, and grow faster with smart
                                automation. From capturing inbound inquiries to sending outbound follow-ups, LimoGen
                                keeps your entire workflow connected and running smoothly.

                            </p>
                            <div class="about-count-item wow fadeInUp" data-wow-delay=".3s">
                                <div class="count-text">
                                    <h2><span class="pp-count">1</span>k+</h2>
                                    <p>
                                        Businesses worldwide
                                    </p>
                                </div>
                                <div class="count-text">
                                    <h2><span class="pp-count">205</span>x</h2>
                                    <p>
                                        More ROI
                                    </p>
                                </div>
                                <div class="count-text">
                                    <h2><span class="pp-count">2.5</span>k</h2>
                                    <p>
                                        Generated on average
                                    </p>
                                </div>
                            </div>
                            <a href="about.php" class="pp-theme-btn wow fadeInUp" data-wow-delay=".5s">Discover More <i
                                    class="fa-solid fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pp-key-feature-section section-padding fix">
        <div class="container">
            <div class="pp-key-feature-wrapper pp-style-2">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="pp-key-feature-content">
                            <div class="pp-section-title mb-0">
                                <span class="pp-sub-title wow fadeInUp">KEY FEATURES</span>
                                <h2 class="wow fadeInUp" data-wow-delay=".3s">
                                    AI-Powered Rental Insights & Smart Fleet Analytics
                                </h2>
                            </div>
                            <p class="pp-text wow fadeInUp" data-wow-delay=".5s">
                                LimoGen’s advanced analytics engine helps you make real-time, data-driven decisions with
                                confidence. Get a complete overview of bookings, revenue, fleet performance, and
                                customer activity — all beautifully visualized inside your dashboard.
                                From demand forecasting to vehicle utilization trends, LimoGen turns complex data into
                                clear insights that help your rental business grow faster and operate smarter. </p>
                            <ul class="pp-feature-list wow fadeInUp" data-wow-delay=".3s">
                                <li>
                                    Real-Time Fleet Performance & Profitability
                                </li>
                                <li>
                                    AI-Driven Booking & Demand Forecasting
                                </li>
                                <li>
                                    Customer & Booking Behavior Analytics
                                </li>
                            </ul>
                            <a href="about.php" class="pp-theme-btn wow fadeInUp" data-wow-delay=".5s">Read More <i
                                    class="fa-solid fa-arrow-right-long"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="pp-key-feature-image">
                            <img src="assets/img/home-1/feature/LimoGen Yearly Revenue.png" alt="img">
                            <div class="pp-key-feature-image-2 float-bob-y">
                                <!-- <img src="assets/img/home-1/graphss.png" alt="img"> -->
                            </div>
                            <div class="pp-key-feature-image-3 float-bob-y">
                                <!-- <img src="assets/img/home-1/feature/05.jpg" alt="img"> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Pp-How-Wowk Section Start -->
    <section class="pp-how-work-section section-padding fix section-bg-2">
        <div class="top-shape">
            <img src="assets/img/home-1/feature/bg-shape.png" alt="img">
        </div>
        <div class="line-shape">
            <img src="assets/img/home-1/feature/line.png" alt="img">
        </div>
        <div class="container">
            <div class="pp-section-title text-center">
                <span class="pp-sub-title wow fadeInUp">
                    How Limogen Works
                    <span class="pp-style-2"></span>
                </span>
                <h2 class="text-white wow fadeInUp" data-wow-delay=".3s">
                    How Limogen Works </h2>
            </div>
            <div class="video-wrapper">
                <video width="800" height="450" controls poster="assets/img/home-1/about/limodemo.jpg">
                    <source src="assets/Limogen.mp4" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>

            <div class="row">
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                    <div class="pp-how-work-items">
                        <h6>STEP-01</h6>
                        <h3>Capture Leads Automatically</h3>
                        <p>
                            Manual lead handling was slow and prone to errors. Limogen captures all inbound and outbound
                            inquiries in one place, so no potential client is ever missed.
                        </p>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".5s">
                    <div class="pp-how-work-items pp-style-2">
                        <h6>STEP-02</h6>
                        <h3>Manage Bookings Seamlessly</h3>
                        <p>
                            Schedule and confirm bookings with just a few clicks. Track vehicle availability, assign
                            drivers, and keep your operations smooth and error-free.
                        </p>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".7s">
                    <div class="pp-how-work-items">
                        <h6>STEP-03</h6>
                        <h3>Track Revenue & Insights</h3>
                        <p>
                            Monitor your earnings in real-time, see which leads convert best, and analyze your
                            performance to make data-driven decisions that grow your business.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </section>


    <!-- Pp-testimonial Section Start -->
    <section class="pp-testimonial-section section-padding fix">
        <div class="container">
            <div class="pp-section-title-area">
                <div class="pp-section-title">
                    <span class="pp-sub-title wow fadeInUp">TESTIMONIALS</span>
                    <h2 class="wow fadeInUp" data-wow-delay=".3s">
                        Success Stories from Our Users
                    </h2>
                </div>
                <div class="pp-array-buttons wow fadeInUp" data-wow-delay=".5s">
                    <button class="array-prev"><i class="fa-solid fa-arrow-left-long"></i></button>
                    <button class="array-next"><i class="fa-solid fa-arrow-right-long"></i></button>
                </div>
            </div>
            <div class="swiper pp-testimonial-slider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="pp-testimonial-card">
                            <p>
                                “Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer fermentum, turpis id
                                bibendum efficitur, arcu nunc pellentesque arcu, nec condimentum eros erat nec orci.
                                Maecenas pretium.”
                            </p>
                            <div class="pp-client-info-item">
                                <div class="pp-client-image">
                                    <img src="assets/img/home-1/testimonial/client-1.png" alt="img">
                                </div>
                                <div class="pp-content">
                                    <h5>Kristin Watson</h5>
                                    <span>Digital Strategist at Nova Agency</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="pp-testimonial-card">
                            <p>
                                “Mauris vehicula iaculis turpis, vel luctus lacus dapibus rhoncus. Nullam dignissim eros
                                ut elit luctus, a ullamcorper risus tristique. Donec imperdiet elit at mi commodo, id
                                consequat diam venenatis.”
                            </p>
                            <div class="pp-client-info-item">
                                <div class="pp-client-image">
                                    <img src="assets/img/home-1/testimonial/client-2.png" alt="img">
                                </div>
                                <div class="pp-testimonial-content">
                                    <h5>Guy Hawkins</h5>
                                    <span>Marketing Manager at GrowFast Inc.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pp-cta Section Start -->
    <section class="pp-cta-section section-padding fix theme-bg">
        <div class="top-shape">
            <img src="assets/img/home-1/cta/bg.png" alt="img">
        </div>
        <div class="container">
            <div class="pp-cta-wrapper">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-6">
                        <div class="pp-cta-image">
                            <img src="assets/img/home-1/cta/cta-1.jpg" alt="img" class="wow img-custom-anim-top"
                                data-wow-duration="1.3s" data-wow-delay="0.3s">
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
                                In vestibulum dui a odio pharetra, nec accumsan sapien consectetur. Pellentesque magna
                                risus, volutpat a vestibulum ut, tempus et quam.
                            </p>
                            <div class="pp-cta-button">
                                <a href="contact.php" class="pp-theme-btn wow fadeInUp" data-wow-delay=".3s">Get Started
                                    <i class="fa-solid fa-arrow-right-long"></i></a>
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
                                    Manage your fleet, bookings, customers, and operations from one powerful dashboard.
                                    LimoGen helps car rental businesses run smoother, grow faster, and deliver a premium
                                    travel experience.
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
                                        Problem/Solution </a>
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
                                        <a href="tel:+001652069800"> +92 300 9669339</a>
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
        (function () {
            const section = document.querySelector('.pp-hero-section');
            const image = document.querySelector('.scroll-zoom-target');
            if (!section || !image) return;

            const maxScale = 1; // kitna zoom in (1.15 = 15%)

            function onScroll() {
                const rect = section.getBoundingClientRect();
                const windowHeight = window.innerHeight;
                const sectionHeight = rect.height || section.offsetHeight;

                // agar section viewport se bahar ho to normal size
                if (rect.bottom < 0 || rect.top > windowHeight) {
                    image.style.transform = 'scale(1)';
                    return;
                }

                // 0 → 1 progress
                let progress = (windowHeight - rect.top) / (windowHeight + sectionHeight);
                if (progress < 0) progress = 0;
                if (progress > 1) progress = 1;

                let scale;
                // first half: zoom IN
                if (progress <= 0.5) {
                    const p = progress / 0.5; // 0–1
                    scale = 1 + (maxScale - 0.5) * p;
                }
                // second half: zoom OUT
                else {
                    const p = (progress - 1) / 0.5; // 0–1
                    scale = maxScale - (maxScale - 1) * p;
                }

                image.style.transform = 'scale(' + scale.toFixed(3) + ')';
            }

            document.addEventListener('scroll', onScroll);
            window.addEventListener('resize', onScroll);
            onScroll();
        })();
    </script>

    <!--<< All JS Plugins >>-->
    <script src="assets/js/jquery-3.7.1.min.js"></script>
    <!--<< Viewport Js >>-->
    <script src="assets/js/viewport.jquery.js"></script>
    <!--<< Bootstrap Js >>-->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <!--<< nice-selec Js >>-->
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <!--<< Waypoints Js >>-->
    <script src="assets/js/jquery.waypoints.js"></script>
    <!--<< Counterup Js >>-->
    <script src="assets/js/jquery.counterup.min.js"></script>
    <!--<< Swiper Slider Js >>-->
    <script src="assets/js/swiper-bundle.min.js"></script>
    <!--<< MeanMenu Js >>-->
    <script src="assets/js/jquery.meanmenu.min.js"></script>
    <!--<< Magnific Popup Js >>-->
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <!--<< Wow Animation Js >>-->
    <script src="assets/js/wow.min.js"></script>
    <!--<< Main.js >>-->
    <script src="assets/js/main.js"></script>
</body>

</html>
