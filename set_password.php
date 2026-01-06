<?php
session_start();
require_once 'config.php';

// Ensure user is logged in OR is a new user who just paid
if (!isset($_SESSION['user_id']) && (!isset($_SESSION['is_new_user']) || $_SESSION['is_new_user'] !== true)) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($password) || empty($confirm_password)) {
        $error = "Please fill in all fields.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";
    } elseif (!preg_match('/[0-9]/', $password)) {
        $error = "Password must contain at least one number.";
    } elseif (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $error = "Password must contain at least one special character.";
    } else {
        // Update password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashed_password, $_SESSION['user_id']]);
            
            $to = $_SESSION['user_email'];
            $subject = "Password Set Successfully - LimoGen";
            $message = "Hello " . $_SESSION['user_name'] . ",\n\nYour password has been successfully set for your LimoGen account.\n\nRegards,\nLimoGen Team";

            // Clear the new user flag
            unset($_SESSION['is_new_user']);

            $headers = "From: no-reply@limogen.com";
            mail($to, $subject, $message, $headers);

            // Redirect to login
            $_SESSION['password_set'] = true;
            header("Location: login.php");
            exit();

        } catch (PDOException $e) {
            $error = "Error updating password: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>  Set Password - LimoGen</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="assets/css/main.css">
    <style>
        .auth-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: #f8f9fa;
            padding: 50px 0;
        }
        .auth-box {
            max-width: 450px;
            margin: 0 auto;
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .auth-title {
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
            text-align: center;
        }
        .password-field-wrapper {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
            z-index: 10;
        }
        .password-strength-meter {
            margin-top: 10px;
            font-size: 0.85rem;
        }
        .requirement {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 5px;
            color: #dc3545;
            transition: all 0.3s ease;
        }
        .requirement.valid {
            color: #198754;
        }
        .requirement i {
            font-size: 0.75rem;
        }
        .pp-theme-btn {
            background: #007bff;
            color: #fff;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .pp-theme-btn:hover {
            background: #0056b3;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <section class="auth-section">
        <div class="container">
            <div class="auth-box">
                <h2 class="auth-title">Set Your Password</h2>
                <p class="text-center mb-4">Please set a password to secure your account before proceeding.</p>
                
                <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="" method="POST" id="passwordForm">
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <div class="password-field-wrapper">
                            <input type="password" name="password" id="password" class="form-control" required>
                            <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                        </div>
                        <div class="password-strength-meter">
                            <div class="requirement" id="req-length">
                                <i class="fas fa-circle"></i> At least 8 characters
                            </div>
                            <div class="requirement" id="req-number">
                                <i class="fas fa-circle"></i> At least one number
                            </div>
                            <div class="requirement" id="req-special">
                                <i class="fas fa-circle"></i> At least one special character
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <div class="password-field-wrapper">
                            <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
                            <i class="fas fa-eye password-toggle" id="toggleConfirmPassword"></i>
                        </div>
                        <div class="requirement" id="req-match" style="margin-top: 5px;">
                            <i class="fas fa-circle"></i> Passwords match
                        </div>
                    </div>
                    <button type="submit" class="pp-theme-btn w-100 border-0" id="submitBtn" disabled>Set Password & Continue</button>
                </form>
            </div>
        </div>
    </section>

    <script>
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('confirm_password');
        const togglePassword = document.getElementById('togglePassword');
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const submitBtn = document.getElementById('submitBtn');

        const reqLength = document.getElementById('req-length');
        const reqNumber = document.getElementById('req-number');
        const reqSpecial = document.getElementById('req-special');
        const reqMatch = document.getElementById('req-match');

        function toggleVisibility(input, icon) {
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        }

        togglePassword.addEventListener('click', () => toggleVisibility(passwordInput, togglePassword));
        toggleConfirmPassword.addEventListener('click', () => toggleVisibility(confirmInput, toggleConfirmPassword));

        function validatePassword() {
            const val = passwordInput.value;
            const confirmVal = confirmInput.value;

            const isLengthValid = val.length >= 8;
            const hasNumber = /[0-9]/.test(val);
            const hasSpecial = /[^A-Za-z0-9]/.test(val);
            const isMatch = val === confirmVal && val !== '';

            updateRequirement(reqLength, isLengthValid);
            updateRequirement(reqNumber, hasNumber);
            updateRequirement(reqSpecial, hasSpecial);
            updateRequirement(reqMatch, isMatch);

            submitBtn.disabled = !(isLengthValid && hasNumber && hasSpecial && isMatch);
        }

        function updateRequirement(element, isValid) {
            if (isValid) {
                element.classList.add('valid');
                element.querySelector('i').classList.replace('fa-circle', 'fa-check-circle');
            } else {
                element.classList.remove('valid');
                element.querySelector('i').classList.replace('fa-check-circle', 'fa-circle');
            }
        }

        passwordInput.addEventListener('input', validatePassword);
        confirmInput.addEventListener('input', validatePassword);
    </script>

</body>
</html>
