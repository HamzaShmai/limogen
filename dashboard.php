<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];

// Fetch active subscription
$stmt = $pdo->prepare("SELECT * FROM subscriptions WHERE user_id = ? ORDER BY end_date DESC LIMIT 1");
$stmt->execute([$user_id]);
$subscription = $stmt->fetch(PDO::FETCH_ASSOC);

$plan_name = "No Active Plan";
$status = "Inactive";
$end_date = null;
$show_renew = false;

if ($subscription) {
    $plan_name = $subscription['plan_name'];
    $status = ucfirst($subscription['status']);
    $end_date = $subscription['end_date'];
    
    // Check if expiring soon (within 3 days)
    $expiry = new DateTime($end_date);
    $today = new DateTime();
    $diff = $today->diff($expiry);
    
    if ($diff->days <= 3 && $diff->invert == 0) {
        $show_renew = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LimoGen - Dashboard</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="assets/css/main.css">
 
</head>
<body>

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
                            <nav id="mobile-menu">
                                <ul>
                                    <li><a href="index.php">Home</a></li>
                                    <li><a href="about.php">About Us</a></li>
                                    <li><a href="services.php">Services</a></li>
                                    <li><a href="pricing.php">Pricing</a></li>
                                    <li><a href="contact.php">Contact Us</a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="header-right d-flex justify-content-end align-items-center">
                        <a href="auth.php?logout=true" class="pp-theme-btn" style="background: #333;">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="dashboard-section">
        <div class="container">
            <div class="dashboard-header">
                <div class="user-info">
                    <h3>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h3>
                    <p><?php echo htmlspecialchars($user_email); ?></p>
                </div>
            </div>

            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php 
                        echo $_SESSION['success_message']; 
                        unset($_SESSION['success_message']);
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-lg-6">
                    <div class="dashboard-card">
                        <h4>Current Plan</h4>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="mb-1"><?php echo htmlspecialchars($plan_name); ?></h5>
                                <span class="plan-status <?php echo $status == 'Active' ? 'status-active' : 'status-inactive'; ?>">
                                    <?php echo $status; ?>
                                </span>
                            </div>
                            <div class="text-end">
                                <?php if ($end_date): ?>
                                    <p class="mb-0 text-muted">Expires on</p>
                                    <strong><?php echo date('M d, Y', strtotime($end_date)); ?></strong>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if ($subscription): ?>
                            <?php if ($status == 'Active' && $show_renew): ?>
                                <div class="alert alert-warning">
                                    Your plan is expiring soon! Renew now to avoid interruption.
                                </div>
                            <?php endif; ?>
                            <a href="pricing.php" class="renew-btn">Renew Plan</a>
                        <?php else: ?>
                            <p>You don't have an active plan.</p>
                            <a href="pricing.php" class="renew-btn">Browse Plans</a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="dashboard-card">
                        <h4>Account Details</h4>
                        <hr>
                        <p><strong>Member Since:</strong> <?php echo date('M Y'); // Placeholder, ideally from DB ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($user_email); ?></p>
                        <a href="#" class="text-primary">Edit Profile</a>
                    </div>
                </div>

                <?php if ($subscription && !empty($subscription['payment_method'])): ?>
                <div class="col-lg-12">
                    <div class="dashboard-card">
                        <h4>Transaction Details</h4>
                        <hr>
                        <div class="row">
                            <div class="col-md-4">
                                <p><strong>Payment Method:</strong> <?php echo ucfirst(htmlspecialchars($subscription['payment_method'])); ?></p>
                            </div>
                            <?php if (!empty($subscription['card_brand'])): ?>
                            <div class="col-md-4">
                                <p><strong>Card Brand:</strong> <?php echo ucfirst(htmlspecialchars($subscription['card_brand'])); ?></p>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($subscription['card_last4'])): ?>
                            <div class="col-md-4">
                                <p><strong>Card Number:</strong> **** **** **** <?php echo htmlspecialchars($subscription['card_last4']); ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- JavaScript Files -->
    <script src="assets/js/jquery-3.7.1.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
