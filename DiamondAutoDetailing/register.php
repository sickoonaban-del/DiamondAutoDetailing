<?php
session_start();
require 'db.php';
require 'mail.php';

// Already logged in? Redirect
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get inputs
    $full_name = trim($_POST['full_name'] ?? '');
    $username  = trim($_POST['username']  ?? '');
    $email     = trim($_POST['email']     ?? '');
    $phone     = trim($_POST['phone']     ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm']  ?? '';

    // Validation
    if (empty($full_name) || empty($username) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters.';
    } else {

        // Check duplicate
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $exists = $stmt->get_result()->fetch_assoc();

        if ($exists) {
            $error = 'Username or email is already registered. Please use a different one.';
        } else {

            // Hash password
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            // Generate token
            $token     = bin2hex(random_bytes(32));          // Real token sent to user
            $tokenHash = hash('sha256', $token);             // Hashed version stored in DB
            $expires   = date('Y-m-d H:i:s', time() + 86400); // 24 hours from now

            $role = 'customer'; // Keep whatever role you used before

            // INSERT as UNVERIFIED user
            $stmt = $conn->prepare("
                INSERT INTO users 
                    (full_name, username, email, password, phone, role, is_verified, verify_token, verify_expires) 
                VALUES 
                    (?, ?, ?, ?, ?, ?, 1, ?, ?)
            ");
            $stmt->bind_param('ssssssss', $full_name, $username, $email, $hashed, $phone, $role, $tokenHash, $expires);

            if ($stmt->execute()) {

                // ===== IMPORTANT: CHANGE THIS URL TO YOUR PROJECT =====
                // If on localhost: http://localhost/project-name
                // If live: https://yourdomain.com
                $baseUrl = "http://localhost/diamondAutoDetailing";  
                
                $verifyUrl = $baseUrl . "/verify.php?email=" . urlencode($email) . "&token=" . urlencode($token);

                // Try to send email
                if (sendVerificationEmail($email, $full_name ?: $username, $verifyUrl)) {
                    $success = "✅ Account created successfully! We sent a verification email to <b>{$email}</b>. Please check your inbox (and spam folder) before logging in.";
                } else {
                    $error = "⚠️ Account created but email failed. You can still log in once admin verifies manually, or configure SMTP properly.";
                }

            } else {
                $error = 'Something went wrong during registration. Error: ' . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up — Diamond Auto Detailing</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
<main class="auth-page">
    <div class="auth-card">

        <div class="auth-logo">
            <img src="public/Logo.jpg" alt="Logo">
            <h2>Create Account</h2>
            <p>Join Diamond Auto Detailing today</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><i class="fas fa-circle-exclamation"></i> <?= $error ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><i class="fas fa-circle-check"></i> <?= $success ?></div>
            <div class="auth-footer">
                <a href="login.php" class="btn-primary" style="display:block;text-align:center;text-decoration:none;margin-top:10px;">
                    <i class="fas fa-right-to-bracket"></i> Go to Login
                </a>
            </div>
        <?php else: ?>

        <form method="POST" action="register.php">
            <div class="form-group">
                <label><i class="fas fa-id-card"></i> Full Name <span style="color:#ef4444">*</span></label>
                <input type="text" name="full_name"
                    placeholder="e.g. Juan Dela Cruz"
                    value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>"
                    required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-at"></i> Username <span style="color:#ef4444">*</span></label>
                <input type="text" name="username"
                    placeholder="e.g. juandc"
                    value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                    required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email Address <span style="color:#ef4444">*</span></label>
                <input type="email" name="email"
                    placeholder="e.g. juan@gmail.com"
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                    required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-phone"></i> Phone Number</label>
                <input type="text" name="phone"
                    placeholder="e.g. 09171234567"
                    value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label><i class="fas fa-lock"></i> Password <span style="color:#ef4444">*</span></label>
                <input type="password" name="password"
                    placeholder="At least 6 characters"
                    required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-lock"></i> Confirm Password <span style="color:#ef4444">*</span></label>
                <input type="password" name="confirm"
                    placeholder="Repeat your password"
                    required>
            </div>

            <button type="submit" class="btn-primary">
                <i class="fas fa-user-plus"></i> Create Account
            </button>
        </form>

        <div class="auth-footer">
            Already have an account? <a href="login.php">Login</a>
        </div>

        <div class="auth-footer" style="margin-top:8px;">
            <a href="index.php"><i class="fas fa-arrow-left"></i> Back to Home</a>
        </div>

        <?php endif; ?>
    </div>
</main>
</body>
</html>
