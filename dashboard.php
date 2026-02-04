<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId   = (int)$_SESSION['user_id'];
$userName = $_SESSION['user_name'];

$sql = "
WITH RECURSIVE team AS (
    SELECT id, name, email, parent_id, 1 AS level
    FROM users
    WHERE parent_id = :uid

    UNION ALL

    SELECT u.id, u.name, u.email, u.parent_id, t.level + 1
    FROM users u
    JOIN team t ON u.parent_id = t.id
    WHERE t.level < 5
)
SELECT * FROM team
ORDER BY level, id
";
$stmt = $pdo->prepare($sql);
$stmt->execute(['uid' => $userId]);
$team = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Affiliate Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Affiliate Dashboard</span>
        <div class="text-white">
            Welcome, <strong><?= htmlspecialchars($userName) ?></strong>
            <a href="logout.php" class="btn btn-outline-light btn-sm ms-3">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    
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
<div class="row g-4 mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm text-center border-success h-100">
            <div class="card-body">
                <h5>Add Affiliate</h5>
                <p class="text-muted">Register a new user under you</p>
                <a href="signup.php?ref=<?= $userId ?>" class="btn btn-success w-100">
                    Signup Affiliate
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm text-center h-100">
            <div class="card-body">
                <h5>Add Sale</h5>
                <p class="text-muted">Record a new sale</p>
                <a href="sale.php" class="btn btn-success w-100">Add Sale</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm text-center h-100">
            <div class="card-body">
                <h5>My Commissions</h5>
                <p class="text-muted">View earned commissions</p>
                <a href="view_commissions.php" class="btn btn-primary w-100">View</a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm text-center h-100">
            <div class="card-body">
                <h5>Sales Report</h5>
                <p class="text-muted">View my sales</p>
                <a href="sale_report.php" class="btn btn-warning w-100">View</a>
            </div>
        </div>
    </div>

</div>

<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">My Affiliate Team (Up to 5 Levels)</h5>
    </div>
    <div class="card-body">

        <?php if (!empty($team)): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Level</th>
                            <th>Name</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($team as $u): ?>
                            <tr>
                                <td>
                                    <span class="badge bg-info">
                                        Level <?= (int)$u['level'] ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($u['name']) ?></td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-warning text-center mb-0">
                You don’t have any affiliates yet.
            </div>
        <?php endif; ?>

    </div>
</div>

</div>

</body>
</html>
