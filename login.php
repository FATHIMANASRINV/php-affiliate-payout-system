<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Affiliate System - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f4f6f8, #e9ecef);
            min-height: 100vh;
        }
        .login-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
        }
        .login-title {
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="col-md-4">
            <?php
            session_start();
            if (!empty($_SESSION['user_id'])) {
                header("Location: dashboard.php");
                exit;
            }
            ?>
            <?php if (!empty($_SESSION['success'])): ?>
                <div class="alert alert-success text-center">
                    <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert-danger text-center">
                    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
            <div class="card login-card">
                <div class="card-body p-4">
                    <h4 class="text-center mb-4 login-title">Affiliate Login</h4>
                    <form method="POST" action="login_process.php">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" autocomplete="off" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" autocomplete="off" name="password" class="form-control" required>
                        </div>
                        <button class="btn btn-primary w-100 mb-3">Login</button>
                        <div class="text-center">
                            <span class="text-muted">Don’t have an account?</span>
                            <a href="signup.php" class="fw-semibold text-decoration-none">Sign up</a>
                        </div>
                    </form>
                </div>
            </div>
            <p class="text-center text-muted mt-3">
                © <?= date('Y') ?> Affiliate System
            </p>

        </div>
    </div>

</body>
</html>
