<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT id, amount, created_at
    FROM sales
    WHERE user_id = ?
    ORDER BY id DESC
");
$stmt->execute([$user_id]);
$sales = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Sales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning d-flex justify-content-between align-items-center">
            <h5 class="mb-0">My Sales Report</h5>
            <a href="dashboard.php" class="btn btn-sm btn-dark">Back</a>
        </div>

        <div class="card-body">
            <?php if ($sales): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Sale Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sales as $sale): ?>
                        <tr>
                            <td><?= $sale['id'] ?></td>
                            <td class="fw-bold text-success">₹<?= number_format($sale['amount'],2) ?></td>
                            <td><?= date('d M Y, h:i A', strtotime($sale['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <div class="alert alert-info text-center">No sales found.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
