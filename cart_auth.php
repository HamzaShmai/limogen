<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['check_user'])) {
    $firstName = trim($_POST['first_name']);
    $lastName = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $fullName = $firstName . ' ' . $lastName;

    if (empty($email) || empty($firstName) || empty($lastName)) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
        exit();
    }

    try {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // If user is logged in and it's their own email, allow them to proceed
            if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user['id']) {
                echo json_encode(['status' => 'proceed', 'message' => 'Proceeding with your account.']);
                exit();
            } else {
                // Email belongs to another account
                echo json_encode(['status' => 'error', 'message' => 'Your Tier has always active on your account.']);
                exit();
            }
        } else {
            // New user - Create account immediately
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $tempPassword = password_hash(bin2hex(random_bytes(10)), PASSWORD_DEFAULT);
            $stmt->execute([$fullName, $email, $tempPassword]);
            $userId = $pdo->lastInsertId();

            // Set session (Log them in)
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_name'] = $fullName;
            $_SESSION['user_email'] = $email;
            $_SESSION['is_new_user'] = true; // Flag to force password set after payment

            echo json_encode(['status' => 'proceed', 'message' => 'Account created. Proceeding to checkout.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
}
?>
