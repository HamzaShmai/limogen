<?php
require __DIR__ . '/vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);


$dotenv->load();


session_start();

$totalPrice = $_POST['totalPrice'] ?? 0;
$paymentMethod = $_POST['payment-method'] ?? '';
$email = $_POST['email'] ?? '';
$firstName = $_POST['first_name'] ?? '';
$lastName = $_POST['last_name'] ?? '';

// Store email and names in session for thankyou page
if (!empty($email)) {
    $_SESSION['customer_email'] = $email;
}
if (!empty($firstName)) {
    $_SESSION['customer_first_name'] = $firstName;
}
if (!empty($lastName)) {
    $_SESSION['customer_last_name'] = $lastName;
}



if (empty($paymentMethod)) {
    echo "Please select a payment method.";
    exit();
}

if ($paymentMethod == 'stripe') {
  
    $stripeSecretKey = $_ENV['STRIPE_SECRET_KEY']; // User provided key

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.stripe.com/v1/checkout/sessions');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_USERPWD, $stripeSecretKey . ':' . '');
    // ok
    $postData = http_build_query([
        'payment_method_types' => ['card'],
        'line_items' => [[
            'price_data' => [ 
                'currency' => 'usd',
                'product_data' => [
                    'name' => 'LimoGen Subscription',
                ],
                'unit_amount' => $totalPrice * 100, // Amount in cents
            ],
            'quantity' => 1,
        ]],
        'customer_email' => $email, // Pass email to Stripe
        'mode' => 'payment',
        'invoice_creation' => ['enabled' => 'true'], // Enable invoice creation
        'payment_intent_data' => [
            'receipt_email' => $email,
        ],
        'success_url' => 'http://localhost/limogen/thankyou.php?session_id={CHECKOUT_SESSION_ID}', // Update with actual domain
        'cancel_url' => 'http://localhost/limogen/cart.php',
    ]);

    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);

    $result = curl_exec($ch);
    if (curl_errno($ch)) {
        echo 'Error:' . curl_error($ch);
    }
    curl_close($ch);

    $response = json_decode($result, true);

    if (isset($response['url'])) {
        header("Location: " . $response['url']);
        exit();
    } else {
        // Fallback or error handling
        echo "Error creating Stripe session: " . ($response['error']['message'] ?? 'Unknown error');
        // For debugging: print_r($response);
    }

} elseif ($paymentMethod == 'paypal') {
    // PayPal Redirect
    $paypalUrl = "https://www.paypal.com/cgi-bin/webscr?cmd=_xclick&business=yourbusiness@example.com&item_name=Subscription Plan&amount=$totalPrice&currency_code=USD";
    header("Location: $paypalUrl");
    exit();
} elseif ($paymentMethod == 'payoneer') {
    echo "Payoneer integration coming soon.";
}
?>
