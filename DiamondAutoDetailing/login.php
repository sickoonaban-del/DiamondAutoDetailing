<?php
session_start();
require 'db.php';

// Already logged in? Go to homepage
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') 
    $login    = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($login) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        // Allow login by username OR email
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param('ss', $login, $login);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();

      if ($user && password_verify($password, $user['password'])) {
    
    // NEW: Check if verified
    if ((int)$user['is_verified'] !== 1) {
        $error = '⚠️ Your account is not verified. Please check your email for the verification link.';
    } else {
        // Original session code:
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['username']  = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email']     = $user['email'];
        $_SESSION['role']      = $user['role'];

        header('Location: index.php');
        exit;
    }
    
} else {
    $error = 'Invalid username/email or password.';
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Diamond Auto Detailing</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<main class="auth-page">
    <div class="auth-card">

        <div class="auth-logo">
            <img src="public/Logo.jpg" alt="Logo">
            <h2>Welcome Back</h2>
            <p>Login to your Diamond Auto account</p>
        </div>
<?php if (isset($_GET['verified'])): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> Email verified successfully! You may now log in.
    </div>
<?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><i class="fas fa-circle-exclamation"></i> <?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label><i class="fas fa-user"></i> Username or Email</label>
                <input type="text" name="login"
                    placeholder="Enter your username or email"
                    value="<?= htmlspecialchars($_POST['login'] ?? '') ?>"
                    required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-lock"></i> Password</label>
                <input type="password" name="password"
                    placeholder="Enter your password"
                    required>
            </div>

            <button type="submit" class="btn-primary">
                <i class="fas fa-right-to-bracket"></i> Login
            </button>
        </form>

        <div class="auth-footer">
            Don't have an account? <a href="register.php">Sign Up</a>
        </div>

        <div class="auth-footer" style="margin-top:8px;">
            <a href="index.php"><i class="fas fa-arrow-left"></i> Back to Home</a>
        </div>

    </div>
</main>
</body>
</html>
