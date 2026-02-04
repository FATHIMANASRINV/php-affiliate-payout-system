<?php
session_start();
if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Sale</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
 <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert-danger text-center">
                    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
                <?php endif; ?>

                <?php if (!empty($_SESSION['success'])): ?>
                <div class="alert alert-success text-center">
                    <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
                <?php endif; ?>
<div class="container mt-5 col-md-4">
<div class="card">
<div class="card-body">
<h4 class="text-center">Add Sale</h4>

<form method="POST" action="sale_process.php">
<input type="number" step="0.01" name="amount" class="form-control mb-3" placeholder="Sale Amount" required>
<button class="btn btn-success w-100">Submit Sale</button>
</form>

</div>
</div>
</div>

</body>
</html>
