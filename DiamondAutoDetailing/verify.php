<?php
session_start();
require 'db.php';

$email = trim($_GET['email'] ?? '');
$token = $_GET['token'] ?? '';

if (!$email || !$token) {
    die("Invalid link. No parameters found.");
}

// Hash the token to match what we stored
$tokenHash = hash('sha256', $token);

// Find user with that exact token + email who isn't verified yet
$stmt = $conn->prepare("SELECT id, is_verified, verify_expires FROM users WHERE email = ? AND verify_token = ? LIMIT 1");
$stmt->bind_param("ss", $email, $tokenHash);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    die("<p style='color:red;text-align:center;margin-top:50px;'>❌ Invalid or expired verification link.<br><a href='login.php'>Back to Login</a></p>");
}

// Already verified? Just send them to login
if ((int)$user['is_verified'] === 1) {
    header("Location: login.php?verified=1");
    exit;
}

// Expired?
if (empty($user['verify_expires']) || strtotime($user['verify_expires']) < time()) {
    die("<p style='color:red;text-align:center;margin-top:50px;'>❌ Link has expired. Please <a href='register.php'>sign up again</a>.</p>");
}

// SUCCESS: Mark verified!
$update = $conn->prepare("UPDATE users SET is_verified=1, verify_token=NULL, verify_expires=NULL WHERE id=?");
$update->bind_param("i", $user['id']);
$update->execute();

header("Location: login.php?verified=1");
exit;