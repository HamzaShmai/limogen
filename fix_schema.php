<?php
require_once 'config.php';

$columns = [
    'payment_method' => "ALTER TABLE subscriptions ADD COLUMN payment_method VARCHAR(50) DEFAULT 'stripe'",
    'stripe_session_id' => "ALTER TABLE subscriptions ADD COLUMN stripe_session_id VARCHAR(255)",
    'card_last4' => "ALTER TABLE subscriptions ADD COLUMN card_last4 VARCHAR(10)" // Just in case, though DESCRIBE showed it
];

foreach ($columns as $col => $sql) {
    try {
        $pdo->exec($sql);
        echo "Column '$col' added successfully.\n";
    } catch (PDOException $e) {
        echo "Column '$col' error: " . $e->getMessage() . "\n";
    }
}

// Also ensure card_brand exists (it should, based on DESCRIBE)
try {
    $pdo->exec("ALTER TABLE subscriptions ADD COLUMN card_brand VARCHAR(50)");
    echo "Column 'card_brand' added successfully.\n";
} catch (PDOException $e) {
    echo "Column 'card_brand' error: " . $e->getMessage() . "\n";
}

?>
