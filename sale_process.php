<?php
session_start();
require 'db.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);
$userId = $_SESSION['user_id'];
$amount = (float)$_POST['amount'];

if ($amount <= 0) {
    $_SESSION['error'] = "Amount Must Be GreaterThan Zero";
    header("Location: sale.php");
    exit;
}
$pdo->prepare(
    "INSERT INTO sales (user_id, amount) VALUES (?, ?)"
)->execute([$userId, $amount]);

$saleId = $pdo->lastInsertId();

/* Commission percentages */
$rates = [1 => 10, 2 => 5, 3 => 3, 4 => 2, 5 => 1];

$currentUser = $userId;

for ($level = 1; $level <= 5; $level++) {

    $stmt = $pdo->prepare("SELECT parent_id FROM users WHERE id = ?");
    $stmt->execute([$currentUser]);
    $parentId = $stmt->fetchColumn();

    if (!$parentId) break;

    $commission = ($amount * $rates[$level]) / 100;
    $pdo->prepare(
        "INSERT INTO commissions
        (user_id, from_user_id, sale_id, level, percentage, amount)
        VALUES (?, ?, ?, ?, ?, ?)"
    )->execute([
        $parentId,
        $userId,
        $saleId,
        $level,
        $rates[$level],
        $commission
    ]);

    $currentUser = $parentId;
}
$_SESSION['success'] = "Sales Added Successfully";
header("Location: sale.php");
exit;
