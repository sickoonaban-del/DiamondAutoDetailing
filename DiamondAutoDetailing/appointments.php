<?php
session_start();
require 'db.php';

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$uid = (int) $_SESSION['user_id'];

// Get all appointments for this user
$appts = $conn->query("
    SELECT * FROM appointments
    WHERE user_id = $uid
    ORDER BY created_at DESC
");

// Cart count for badge
$count_res  = $conn->query("SELECT SUM(quantity) as total FROM cart WHERE user_id = $uid");
$cart_count = $count_res->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments — Diamond Auto Detailing</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- NAVBAR -->
<header>
    <nav class="navbar">
        <div class="nav-left">
            <img src="public/Logo.jpg" class="nav-logo" alt="Logo">
            <span class="brand-name">Diamond Auto Detailing</span>
        </div>
        <ul class="nav-links">
            <li><a href="index.php#about">About</a></li>
            <li><a href="index.php#services">Services</a></li>
        </ul>
        <div class="nav-right">
            <a href="cart.php" class="nav-icon-btn" title="Cart">
                <i class="fas fa-car"></i>
                <?php if ($cart_count > 0): ?>
                    <span class="badge"><?= $cart_count ?></span>
                <?php endif; ?>
            </a>
            <div class="account-dropdown">
                <button class="nav-icon-btn account-btn">
                    <i class="fas fa-user-circle"></i>
                    <span class="account-name"><?= htmlspecialchars($_SESSION['username']) ?></span>
                </button>
                <div class="dropdown-menu">
                    <div class="dropdown-header">
                        <strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong>
                        <small><?= htmlspecialchars($_SESSION['email']) ?></small>
                    </div>
                    <a href="appointments.php"><i class="fas fa-calendar-check"></i> My Appointments</a>
                    <a href="cart.php"><i class="fas fa-car"></i> My Cart</a>
                    <a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
        </div>
    </nav>
</header>

<main class="page-wrapper">
    <h1 class="page-title"><i class="fas fa-calendar-check"></i> My Appointments</h1>

    <?php if ($appts->num_rows === 0): ?>
        <div class="empty-cart">
            <i class="fas fa-calendar-xmark"></i>
            <h3>No appointments yet</h3>
            <p>Book a service to get started</p>
            <a href="index.php#services"><i class="fas fa-arrow-left"></i> Browse Services</a>
        </div>
    <?php else: ?>

    <?php while ($appt = $appts->fetch_assoc()):
        // Get items for this appointment
        $appt_id = $appt['id'];
        $items_res = $conn->query("SELECT * FROM appointment_items WHERE appointment_id = $appt_id");
    ?>

    <div class="appt-card">
        <div class="appt-header">
            <div>
                <div class="appt-id">Booking #<?= str_pad($appt['id'], 4, '0', STR_PAD_LEFT) ?></div>
                <div class="appt-date">
                    <i class="fas fa-calendar"></i>
                    <?= date('F j, Y', strtotime($appt['appointment_date'])) ?>
                    at
                    <?= date('h:i A', strtotime($appt['appointment_time'])) ?>
                </div>
                <div style="font-size:0.85rem; color:var(--text-muted); margin-top:4px;">
                    <i class="fas fa-location-dot"></i>
                    <?= htmlspecialchars($appt['address']) ?>
                </div>
            </div>
            <span class="status-badge status-<?= $appt['status'] ?>">
                <?= ucfirst($appt['status']) ?>
            </span>
        </div>

        <!-- Services in this appointment -->
        <div class="appt-items">
            <?php while ($item = $items_res->fetch_assoc()): ?>
            <div class="appt-item">
                <span><?= htmlspecialchars($item['service_name']) ?> × <?= $item['quantity'] ?></span>
                <span>₱<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
            </div>
            <?php endwhile; ?>
        </div>

        <!-- Footer row -->
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
            <div>
                <span style="font-size:0.85rem; color:var(--text-muted);">
                    <i class="fas fa-credit-card"></i>
                    Payment: <strong style="color:var(--text)"><?= ucfirst($appt['payment_method']) ?></strong>
                </span>
                <span style="font-size:0.8rem; color:var(--text-muted); margin-left:16px;">
                    Booked: <?= date('M j, Y g:i A', strtotime($appt['created_at'])) ?>
                </span>
            </div>
            <div class="appt-total">
                <span>Total:</span>
                <span style="margin-left:12px;">₱<?= number_format($appt['total_amount'], 2) ?></span>
            </div>
        </div>
    </div>

    <?php endwhile; ?>

    <div style="text-align:center; margin-top:24px;">
        <a href="index.php#services" class="btn-primary" style="display:inline-block; width:auto; padding:12px 28px; text-decoration:none;">
            <i class="fas fa-plus"></i> Book Another Service
        </a>
    </div>

    <?php endif; ?>
</main>

<script>
const accountBtn = document.querySelector('.account-btn');
if (accountBtn) {
    accountBtn.addEventListener('click', () => {
        document.querySelector('.account-dropdown').classList.toggle('open');
    });
    document.addEventListener('click', e => {
        if (!e.target.closest('.account-dropdown'))
            document.querySelector('.account-dropdown')?.classList.remove('open');
    });
}
</script>

</body>
</html>
