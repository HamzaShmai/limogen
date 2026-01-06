<?php
session_start(); // Start the session to access cart data
require_once 'plans_config.php';

// Check if user is logged in
// Check if user is logged in - REMOVED to allow guest checkout flow
// if (!isset($_SESSION['user_id'])) {
//     $_SESSION['redirect_url'] = 'cart.php';
//     header("Location: signup.php");
//     exit();
// }

// Handle Remove Item Action
if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    $idToRemove = $_GET['id'];
    if (isset($_SESSION['cart'][$idToRemove])) {
        unset($_SESSION['cart'][$idToRemove]);
        // Re-index array to avoid gaps
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header("Location: cart.php");
    exit();
}

// If the cart is empty, redirect to the pricing page
if (empty($_SESSION['cart'])) {
    header("Location: pricing.php");
    exit();
}

// Get the cart items from the session
$cartItems = $_SESSION['cart'];
$totalPrice = 0;

foreach ($cartItems as $item) {
    $totalPrice += $item['price']; // Sum the total price
}

// Get the number of items in the cart
$cartItemCount = count($cartItems);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LimoGen - Your Cart</title>
    <!-- CSS links -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/meanmenu.css">
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .cart-section {
            padding: 100px 0;
            height:150vh;
            background-color: #f9f9f9;
        }
        .cart-table {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.05);
            overflow: hidden;
            margin-bottom: 30px;
        }
        .cart-table table {
            width: 100%;
            border-collapse: collapse;
        }
        .cart-table th {
            background-color: #f4f4f4;
            padding: 20px;
            text-align: left;
            font-weight: 600;
            color: #333;
        }
        .cart-table td {
            padding: 20px;
            border-bottom: 1px solid #eee;
            color: #666;
        }
        .cart-table td.product-name {
            font-weight: 600;
            color: #333;
            font-size: 18px;
        }
        .cart-table td.product-price {
            font-weight: 600;
            color: var(--theme-color);
            font-size: 18px;
        }
        .cart-summary {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.05);
        }
        .cart-summary h3 {
            margin-bottom: 20px;
            font-size: 24px;
            font-weight: 700;
        }
        .cart-summary ul {
            list-style: none;
            padding: 0;
            margin: 0 0 20px 0;
        }
        .cart-summary ul li {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
            font-size: 16px;
            color: #666;
        }
        .cart-summary ul li:last-child {
            border-bottom: none;
            font-weight: 700;
            color: #333;
            font-size: 20px;
        }
        .checkout-btn {
            display: block;
            width: 100%;
            padding: 15px;
            background-color: var(--theme-color); /* Assuming theme color variable exists */
            color: #fff;
            text-align: center;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        .checkout-btn:hover {
            background-color: #333;
            color: #fff;
        }
        /* Fallback if var(--theme-color) isn't defined in main.css */
        :root {
            --theme-color: #FF5E14; 
        }
    </style>
</head>
<body>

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
                        <div class="mean-push"></div>
                        <nav id="mobile-menu">
                            <ul>
                                <li class="has-dropdown active menu-thumb">
                                    <a href="index.html">Home</a>
                                </li>
                                <li class="has-dropdown active d-xl-none">
                                    <a href="index.html" class="border-none">Home</a>
                                </li>
                                <li><a href="about.html">About Us</a></li>
                                <li><a href="services.html">Services</a></li>
                                <li><a href="demo-video.html">Demo / Video</a></li>
                                <li><a href="pricing.php">Pricing</a></li>
                                <li><a href="contact.php">Contact Us</a></li>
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

                    <!-- Get a quote button -->
                    <a href="contact.php" class="pp-theme-btn">
                        Get a quote <i class="fa-solid fa-arrow-right-long"></i>
                    </a>

                    <!-- Mobile Hamburger Icon -->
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
  <div class="pp-breadcrumb-wrapper fix bg-cover" style="background-image: url(assets/img/inner-page/breadcrumb2.png);">
        <div class="container">
            <div class="pp-page-heading">
                <div class="pp-breadcrumb-sub-title">
                    <h1 class="wow fadeInUp" data-wow-delay=".3s">Shopping Cart</h1>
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
                        Shopping Cart
                    </li>
                </ul>
            </div>
        </div>
    </div>

<section class="cart-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="cart-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cartItems as $index => $item): ?>
                            <tr>
                                <td class="product-name">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-wrapper me-3" style="width: 50px; height: 50px; background: #f4f4f4; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <i class="fa-solid fa-box-open" style="color: var(--theme-color); font-size: 20px;"></i>
                                        </div>
                                        <?php 
                                            echo ucfirst($item['plan']); 
                                            
                                            // Find plan details
                                            $planDetails = null;
                                            foreach ($plans as $period => $periodPlans) {
                                                foreach ($periodPlans as $p) {
                                                    if ($p['cart_name'] === $item['plan']) {
                                                        $planDetails = $p;
                                                        break 2;
                                                    }
                                                }
                                            }

                                            if ($planDetails) {
                                                echo '<ul class="mt-2" style="list-style: none; padding-left: 0; font-size: 14px; color: #666;">';
                                                foreach ($planDetails['features'] as $feature) {
                                                    echo '<li><i class="fa-solid fa-check" style="color: var(--theme-color); margin-right: 5px;"></i> ' . $feature['text'] . '</li>';
                                                }
                                                echo '</ul>';
                                            }
                                        ?>
                                    </div>
                                </td>
                                <td class="product-price">$<?php echo $item['price']; ?></td>
                                <td>
                                    <a href="cart.php?action=remove&id=<?php echo $index; ?>" class="text-danger" onclick="return confirm('Are you sure you want to remove this item?');">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="cart-summary">
                    <h3>Cart Totals</h3>
                    <ul>
                        <li>
                            <span>Subtotal</span>
                            <span>$<?php echo $totalPrice; ?></span>
                        </li>
                        <li>
                            <span>Total</span>
                            <span>$<?php echo $totalPrice; ?></span>
                        </li>
                    </ul>
                    <form id="checkoutForm" action="payment_gateway.php" method="post">
                        <input type="hidden" name="totalPrice" value="<?php echo $totalPrice; ?>">
                        
                        <div id="user-details">
                            <div class="mb-3">
                                <label for="first_name" class="form-label fw-bold">First Name</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" required placeholder="First Name" value="<?php echo isset($_SESSION['user_name']) ? explode(' ', $_SESSION['user_name'])[0] : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="last_name" class="form-label fw-bold">Last Name</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" required placeholder="Last Name" value="<?php echo isset($_SESSION['user_name']) ? (count(explode(' ', $_SESSION['user_name'])) > 1 ? explode(' ', $_SESSION['user_name'])[1] : '') : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" required placeholder="Enter your email" value="<?php echo isset($_SESSION['user_email']) ? htmlspecialchars($_SESSION['user_email']) : ''; ?>">
                            </div>
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <p class="small text-muted">Logged in as <?php echo htmlspecialchars($_SESSION['user_name']); ?>. <a href="auth.php?logout=true">Logout</a></p>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Select Payment Method:</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment-method" id="stripe" value="stripe" checked>
                                <label class="form-check-label" for="stripe">
                                    Stripe (Credit Card)
                                </label>
                            </div>
                        </div>

                        <button type="submit" id="proceedBtn" class="pp-theme-btn w-100 border-0">Proceed to Checkout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const firstName = document.getElementById('first_name').value;
    const lastName = document.getElementById('last_name').value;
    const email = document.getElementById('email').value;
    const proceedBtn = document.getElementById('proceedBtn');

    if (!firstName || !lastName || !email) {
        alert('Please fill in all fields.');
        return;
    }

    // Disable button to prevent double submission
    proceedBtn.disabled = true;
    proceedBtn.innerText = 'Processing...';

    const formData = new FormData();
    formData.append('check_user', '1');
    formData.append('first_name', firstName);
    formData.append('last_name', lastName);
    formData.append('email', email);

    fetch('cart_auth.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'proceed') {
            // User exists or new account created, proceed to payment
            console.log(data.message);
            document.getElementById('checkoutForm').submit();
        } else if (data.status === 'error') {
            alert(data.message);
            proceedBtn.disabled = false;
            proceedBtn.innerText = 'Proceed to Checkout';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
        proceedBtn.disabled = false;
        proceedBtn.innerText = 'Proceed to Checkout';
    });
});
</script>


<!-- <script>
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
  e.preventDefault();

  const firstName = document.getElementById('first_name').value.trim();
  const lastName  = document.getElementById('last_name').value.trim();
  const email     = document.getElementById('email').value.trim();
  const proceedBtn = document.getElementById('proceedBtn');

  if (!firstName || !lastName || !email) {
    alert('Please fill in all fields.');
    return;
  }

  proceedBtn.disabled = true;
  proceedBtn.innerText = 'Processing...';

  // ✅ user_name generate (email se)
  const userName = email.split('@')[0].toLowerCase().replace(/[^a-z0-9._-]/g,'') + '_' + Date.now();

  const formData = new FormData();
  formData.append('action', 'save_user');      // ✅ MUST MATCH PHP DISPATCHER
  formData.append('user_name', userName);
  formData.append('first_name', firstName);
  formData.append('last_name', lastName);
  // optional (agar Users me email store karna ho)
  formData.append('email', email);

  fetch('https://zabrin.xyz/limogen/index.php?entryPoint=CustomEntryPoint', {
    method: 'POST',
    body: formData
    
  })
  .then(r => r.json())
  .then(res => {
    if (res.success) {
      console.log('CRM user created:', res.id);
      // ✅ proceed original checkout submit
      document.getElementById('checkoutForm').submit();
    } else {
      alert(res.message || 'CRM error');
      proceedBtn.disabled = false;
      proceedBtn.innerText = 'Proceed to Checkout';
    }
  })
  .catch(err => {
    console.error(err);
    alert('An error occurred. Please try again.');
    proceedBtn.disabled = false;
    proceedBtn.innerText = 'Proceed to Checkout';
  });
});
</script> -->


<!-- Footer Section Start -->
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
                                <a href="index.html" class="pp-footer-logo">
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
                                    <a href="index.html">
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
                                    <a href="pricing.html">
                                        Pricing
                                    </a>
                                </li>
                                <li>
                                    <a href="service.html">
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
<!-- Footer Section End -->

<!-- JavaScript Files -->
<script src="assets/js/jquery-3.7.1.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>

</body>
</html>
