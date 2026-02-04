<?php
    session_start();
    require 'db.php';
    $refId = isset($_GET['ref']) ? (int)$_GET['ref'] : null;
    $refUser = null;
    if (!empty($_GET['ref'])) {
        $stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE id = ?");
        $stmt->execute([(int)$_GET['ref']]);
        $refUser = $stmt->fetch();
    }
    if (!$refUser && !empty($_SESSION['user_id'])) {
        $stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $refUser = $stmt->fetch();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Affiliate Signup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-8 col-lg-6">
                <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert-danger text-center">
                    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
                <?php endif; ?>
                <div class="card shadow-lg">
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <i class="bi bi-person-plus-fill text-success fs-1"></i>
                            <h4 class="fw-bold mt-2">Affiliate Signup</h4>
                        </div>
                        <form method="POST" action="add_user_process.php">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Referred By </label>
                                <?php if ($refUser): ?>
                                <input type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($refUser['name'].' ('.$refUser['email'].')') ?>"
                                readonly>
                                <input type="hidden" name="parent_id" value="<?= $refUser['id'] ?>">
                                <?php else: ?>
                                <input type="email"
                                class="form-control"
                                name="ref_email"
                                placeholder="Enter referrer email ">
                                <?php endif; ?>
                            </div>


                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Confirm Password</label>
                                    <input type="password" name="confirm_password" class="form-control" required>
                                </div>
                            </div>

                            <button class="btn btn-success w-100">Create Account</button>

                        </form>

                        <div class="text-center mt-3">
                            Already have an account?
                            <a href="login.php">Login</a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
