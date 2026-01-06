<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LimoGen - Login</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/all.min.css">
    <link rel="stylesheet" href="assets/css/main.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
</head>
<body>

    <section class="auth-section">
        <div class="container">
            <div class="auth-box">
                   <div class="logo-mun">
                        <a href="index.php" class="header-logo">
                            <img src="assets/img/logo/logo.png" alt="logo-img" style="width: 190px;">
                        </a>
</div>
                <h2 class="auth-title">Welcome Back</h2>
             
                     
                    
                
                <?php if(isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger">
                        <?php 
                            echo $_SESSION['error']; 
                            unset($_SESSION['error']);
                        ?>
                    </div>
                <?php endif; ?>

                <form action="auth.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" name="login" class="pp-theme-btn w-100 border-0">Sign In</button>
                </form>

                <div class="divider">
                    <span>OR</span>
                </div>

                <a href="#" class="social-btn google-btn">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/5/53/Google_%22G%22_Logo.svg" alt="Google" width="20" style="margin-right: 10px;">
                    Sign in with Google
                </a>
                <a href="#" class="social-btn apple-btn">
                    <i class="fab fa-apple" style="margin-right: 10px; font-size: 20px;"></i>
                    Sign in with Apple
                </a>

                <div class="text-center mt-4">
                    <p>Don't have an account? <a href="signup.php" style="color: var(--theme-color);">Sign Up</a></p>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            const formData = new FormData(form);
            formData.append('login', '1'); // Ensure login action is set
            formData.append('ajax', '1');  // Flag for AJAX request

            // Show loading state
            Swal.fire({
                title: 'Logging in...',
                text: 'Please wait while we verify your credentials.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            fetch('auth.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = data.redirect;
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: data.message
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'System Error',
                    text: 'Something went wrong. Please try again later.'
                });
            });
        });
    </script>
</body>
</html>
