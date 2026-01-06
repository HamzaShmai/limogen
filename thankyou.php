<?php
session_start();

$emailSent = false;
$customerEmail = $_SESSION['customer_email'] ?? '';
$firstName = $_SESSION['customer_first_name'] ?? 'Customer';
$lastName = $_SESSION['customer_last_name'] ?? '';
$fullName = trim("$firstName $lastName");

// Get plan details from cart (assuming single item or taking the first one for the email)
$planName = 'LimoGen Subscription';
$planPrice = '0';
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $item = reset($_SESSION['cart']); // Get the first item
    $planName = ucfirst($item['plan']);
    $planPrice = $item['price'];
}

if (!empty($customerEmail)) {
    $to = $customerEmail;
    $subject = "Payment Successful - LimoGen Plan Activated";
    
    // Professional HTML Email Template
    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 10px; }
            .header { background-color: #FF5E14; color: #fff; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { padding: 20px; }
            .details { background-color: #f9f9f9; padding: 15px; border-radius: 5px; margin: 20px 0; }
            .footer { text-align: center; font-size: 12px; color: #999; margin-top: 20px; }
            .button { display: inline-block; padding: 10px 20px; background-color: #FF5E14; color: #fff; text-decoration: none; border-radius: 5px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>Payment Successful!</h1>
            </div>
            <div class='content'>
                <p>Dear $fullName,</p>
                <p>Thank you for your payment. Your transaction has been successfully processed, and your LimoGen plan is now active.</p>
                
                <div class='details'>
                    <h3>Order Details:</h3>
                    <p><strong>Plan:</strong> $planName</p>
                    <p><strong>Amount Paid:</strong> $$planPrice</p>
                    <p><strong>Status:</strong> Active</p>
                </div>
                
                <p>You can now log in to your dashboard and start using all the features included in your plan.</p>
                
                <p style='text-align: center;'>
                    <a href='https://zabrin.xyz/limogen/dashboard.php' class='button' style='color: #ffffff;'>Go to Dashboard</a>
                </p>
            </div>
            <div class='footer'>
                <p>&copy; " . date('Y') . " LimoGen. All rights reserved.</p>
                <p>If you have any questions, please contact our support team.</p>
            </div>
        </div>
    </body>
    </html>
    ";

    // Always set content-type when sending HTML email
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= 'From: LimoGen <noreply@zabrin.xyz>' . "\r\n"; 

    // Send email
    if(mail($to, $subject, $message, $headers)) {
        $emailSent = true;
    }

    // Save Subscription to Database for all users
    require_once 'config.php';
    require_once __DIR__ . '/vendor/autoload.php';
    
    $payment_method = 'stripe';
    $card_brand = '';
    $card_last4 = '';
    $stripe_session_id = $_GET['session_id'] ?? '';

    if (!empty($stripe_session_id)) {
        try {
            $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
            $dotenv->load();
            $stripeSecretKey = $_ENV['STRIPE_SECRET_KEY'];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://api.stripe.com/v1/checkout/sessions/$stripe_session_id?expand[]=payment_intent.payment_method");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_USERPWD, $stripeSecretKey . ':' . '');
            
            $result = curl_exec($ch);
            if (curl_errno($ch)) {
                error_log('Stripe API Error:' . curl_error($ch));
            } else {
                $session = json_decode($result, true);
                
                if (isset($session['payment_intent']['payment_method'])) {
                    $pm = $session['payment_intent']['payment_method'];
                    if (isset($pm['type']) && $pm['type'] === 'card') {
                        $card_brand = $pm['card']['brand'] ?? '';
                        $card_last4 = $pm['card']['last4'] ?? '';
                    }
                }
            }
            curl_close($ch);
        } catch (Throwable $e) {
            error_log("Stripe session retrieve failed: " . $e->getMessage());
        }
    }

    if (isset($_SESSION['user_id']) && isset($_SESSION['cart'])) {
        $user_id = $_SESSION['user_id'];
        
        foreach ($_SESSION['cart'] as $item) {
            $plan_name = $item['plan'];
            // Determine duration based on plan name (Monthly/Yearly)
            $duration = (strpos($plan_name, 'Yearly') !== false) ? '+1 year' : '+1 month';
            $start_date = date('Y-m-d');
            $end_date = date('Y-m-d', strtotime($duration));
            
            try {
                $stmt = $pdo->prepare("INSERT INTO subscriptions (user_id, plan_name, start_date, end_date, status, payment_method, card_brand, card_last4, stripe_session_id) VALUES (?, ?, ?, ?, 'active', ?, ?, ?, ?)");
                $stmt->execute([$user_id, $plan_name, $start_date, $end_date, $payment_method, $card_brand, $card_last4, $stripe_session_id]);
            } catch (PDOException $e) {
                // Log error or handle silently
                error_log("Subscription insert failed: " . $e->getMessage());
            }
        }
    }
    
    // Clear the cart after successful payment
    unset($_SESSION['cart']);

    // If it's a new user, redirect to set password page
    if (isset($_SESSION['is_new_user']) && $_SESSION['is_new_user'] === true) {
        header("Location: set_password.php");
        exit();
    }

    // For existing users, show the thank you page
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Thank You - LimoGen</title>
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="assets/css/all.min.css">
        <link rel="stylesheet" href="assets/css/main.css">
        <style>
            .thankyou-section {
                padding: 100px 0;
                text-align: center;
                min-height: 60vh;
                display: flex;
                align-items: center;
            }
            .thankyou-box {
                background: #fff;
                padding: 50px;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                max-width: 600px;
                margin: 0 auto;
            }
            .thankyou-icon {
                font-size: 80px;
                color: #28a745;
                margin-bottom: 20px;
            }
        </style>
    </head>
    <body>
        <section class="thankyou-section">
            <div class="container">
                <div class="thankyou-box">
                    <div class="thankyou-icon">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <h1 class="mb-3">Thank You!</h1>
                    <p class="lead mb-4">Your payment was successful and your plan has been activated. An email confirmation has been sent to <strong><?php echo htmlspecialchars($customerEmail); ?></strong>.</p>
                    <a href="dashboard.php" class="pp-theme-btn">Go to Dashboard <i class="fa-solid fa-arrow-right-long ms-2"></i></a>
                </div>
            </div>
        </section>
    </body>
    </html>
    <?php
} else {
    // If accessed directly without session data
    header("Location: index.php");
    exit();
}
?>
