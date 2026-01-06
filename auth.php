<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'config.php';

// Helper function for response
function sendResponse($success, $message, $redirect = null) {
    if (isset($_POST['ajax'])) {
        header('Content-Type: application/json');
        echo json_encode(['success' => $success, 'message' => $message, 'redirect' => $redirect]);
        exit();
    } else {
        if (!$success) {
            $_SESSION['error'] = $message;
            header("Location: " . ($redirect ?? 'login.php'));
        } else {
            header("Location: " . ($redirect ?? 'dashboard.php'));
        }
        exit();
    }
}

// Handle Registration
if (isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Basic validation
    if (empty($name) || empty($email) || empty($password)) {
        sendResponse(false, "All fields are required.", "signup.php");
    }

    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        sendResponse(false, "Email already exists. Please sign in.", "login.php");
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $hashed_password]);
        
        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;

        // Redirect to cart if they came from there, otherwise dashboard
        sendResponse(true, "Registration successful!", "dashboard.php");
    } catch (PDOException $e) {
        sendResponse(false, "Registration failed: " . $e->getMessage(), "signup.php");
    }
}

// Handle Login
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        sendResponse(false, "Email and password are required.", "login.php");
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];

        // Redirect to intended page or dashboard
        $redirect_url = isset($_SESSION['redirect_url']) ? $_SESSION['redirect_url'] : 'dashboard.php';
        if (isset($_SESSION['redirect_url'])) unset($_SESSION['redirect_url']);
        
        sendResponse(true, "Login successful!", $redirect_url);
    } else {
        sendResponse(false, "Invalid email or password.", "login.php");
    }
}

// Handle Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>
