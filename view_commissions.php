<?php
session_start();
require 'db.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT 
    c.sale_id,
    u.name,
    us.name AS from_name,
    c.level,
    c.amount
    FROM commissions c
    JOIN users u  ON u.id = c.user_id
    JOIN users us ON us.id = c.from_user_id
    ORDER BY c.sale_id, c.level
    ");
$stmt->execute([$user_id]);
$data = $stmt->fetchAll();
$total = 0;
foreach ($data as $row) {
    $total += $row['amount'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Commissions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between">
                <h5 class="mb-0">My Commission Report</h5>
                <a href="dashboard.php" class="btn btn-sm btn-light">Back to Dashboard</a>
            </div>
            <div class="card-body">
                <?php if (count($data) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Sale ID</th>
                                    <th>User</th>
                                    <th>From User</th>
                                    <th>Level</th>
                                    <th>Commission (₹)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($data as $row): ?>
                                    <tr>
                                        <td>#00<?= htmlspecialchars($row['sale_id']) ?></td>
                                        <td><?= htmlspecialchars($row['name']) ?></td>
                                        <td><?= htmlspecialchars($row['from_name']) ?></td>
                                        <td>Level <?= $row['level'] ?></td>
                                        <td class="fw-bold text-success">₹<?= number_format($row['amount'], 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="table-success">
                                    <th colspan="4" class="text-end">Total Commission</th>
                                    <th>₹<?= number_format($total, 2) ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning text-center">
                        No commissions earned yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
