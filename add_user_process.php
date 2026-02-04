<?php
session_start();
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: signup.php");
    exit;
}
$name  = trim($_POST['name']);
$email = trim($_POST['email']);
$pass  = $_POST['password'];
$confirm = $_POST['confirm_password'];
$parentId = isset($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
$refId = isset($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
$refQuery = $refId ? '?ref=' . $refId : '';
if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = "Invalid name or email";
    header("Location: signup.php" . $refQuery);
    exit;
}
if ($pass !== $confirm) {
    $_SESSION['error'] = "Passwords do not match";
    header("Location: signup.php" . $refQuery);
    exit;
}
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    $_SESSION['error'] = "Email already exists";
    header("Location: signup.php" . $refQuery);
    exit;
}
if (!empty($_POST['parent_id'])) {
    $parentId = (int)$_POST['parent_id'];
}
if (!$parentId && !empty($_POST['ref_email'])) {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([trim($_POST['ref_email'])]);
    $ref = $stmt->fetch();
    if (!$ref) {
        $_SESSION['error'] = "Referral email does not exist";
        header("Location: signup.php");
        exit;
    }
    $parentId = $ref['id'];
}
$hash = password_hash($pass, PASSWORD_DEFAULT);
$stmt = $pdo->prepare(
    "INSERT INTO users (name, email, password, parent_id)
    VALUES (?, ?, ?, ?)"
);
$stmt->execute([$name, $email, $hash, $parentId]);
$_SESSION['success'] = "Signup successful! Please login.";
header("Location: login.php");
exit;
