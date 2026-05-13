<?php
session_start();
require 'db.php';

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$uid = (int) $_SESSION['user_id'];

// Get cart items
$cart_res = $conn->query("
    SELECT c.id as cart_id, c.quantity, s.id as service_id, s.name, s.price
    FROM cart c
    JOIN services s ON c.service_id = s.id
    WHERE c.user_id = $uid
");

$cart_items = [];
$total = 0;
while ($row = $cart_res->fetch_assoc()) {
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $cart_items[] = $row;
}

// Cart empty? Go back to cart
if (empty($cart_items)) {
    header('Location: cart.php');
    exit;
}

$error   = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date    = $_POST['appointment_date']   ?? '';
    $time    = $_POST['appointment_time']   ?? '';
    $address = trim($_POST['address']       ?? '');
    $notes   = trim($_POST['notes']         ?? '');
    $payment = $_POST['payment_method']     ?? 'cash';

    if (empty($date) || empty($time) || empty($address)) {
        $error = 'Please fill in all required fields (date, time, address).';
    } elseif (strtotime($date) < strtotime('today')) {
        $error = 'Appointment date cannot be in the past.';
    } else {
        // Insert appointment
        $stmt = $conn->prepare("
            INSERT INTO appointments (user_id, appointment_date, appointment_time, address, notes, payment_method, total_amount)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param('isssssd', $uid, $date, $time, $address, $notes, $payment, $total);
        $stmt->execute();
        $appt_id = $conn->insert_id;

        // Insert appointment items
        foreach ($cart_items as $item) {
            $stmt2 = $conn->prepare("
                INSERT INTO appointment_items (appointment_id, service_id, service_name, quantity, price)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt2->bind_param('iisid', $appt_id, $item['service_id'], $item['name'], $item['quantity'], $item['price']);
            $stmt2->execute();
        }

        // Clear the cart
        $conn->query("DELETE FROM cart WHERE user_id = $uid");

        $success = true;
    }
}

// Time slots
$time_slots = ['08:00', '09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment — Diamond Auto Detailing</title>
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
                    <a href="cart.php"><i class="fas fa-car"></i> My Services</a>
                    <a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
        </div>
    </nav>
</header>

<main class="page-wrapper">

    <?php if ($success): ?>
    <!-- SUCCESS -->
    <div style="text-align:center; padding:60px 20px;">
        <div style="font-size:5rem; margin-bottom:20px;">✅</div>
        <h2 style="font-size:2rem; font-weight:800; color:#22c55e; margin-bottom:12px;">Booking Confirmed!</h2>
        <p style="color:var(--text-muted); font-size:1.05rem; max-width:500px; margin:0 auto 32px;">
            Your appointment has been submitted successfully. We'll contact you to confirm your schedule.
        </p>
        <div style="display:flex; gap:14px; justify-content:center; flex-wrap:wrap;">
            <a href="appointments.php" class="btn-primary" style="display:inline-block; width:auto; padding:12px 28px; text-decoration:none;">
                <i class="fas fa-calendar-check"></i> View My Appointments
            </a>
            <a href="index.php" style="display:inline-block; padding:12px 28px; border:1px solid var(--border); border-radius:9px; color:var(--text-muted); font-weight:600; text-decoration:none;">
                <i class="fas fa-home"></i> Back to Home
            </a>
        </div>
    </div>

    <?php else: ?>

    <h1 class="page-title"><i class="fas fa-calendar-plus"></i> Book Appointment</h1>

    <?php if ($error): ?>
        <div class="alert alert-error"><i class="fas fa-circle-exclamation"></i> <?= $error ?></div>
    <?php endif; ?>

    <div style="display:grid; grid-template-columns: 1fr 360px; gap:24px; align-items:start;">

        <!-- LEFT: Form -->
        <form method="POST" action="appointment.php">

            <!-- Date & Time -->
            <div class="appt-form">
                <h3><i class="fas fa-calendar"></i> Schedule</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label>Appointment Date <span style="color:#ef4444">*</span></label>
                        <input type="date" name="appointment_date"
                            min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                            value="<?= htmlspecialchars($_POST['appointment_date'] ?? '') ?>"
                            required>
                    </div>
                    <div class="form-group">
                        <label>Preferred Time <span style="color:#ef4444">*</span></label>
                        <select name="appointment_time" required>
                            <option value="">-- Select Time --</option>
                            <?php foreach ($time_slots as $slot): ?>
                            <option value="<?= $slot ?>"
                                <?= (($_POST['appointment_time'] ?? '') === $slot) ? 'selected' : '' ?>>
                                <?= date('h:i A', strtotime($slot)) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Address -->
            <div class="appt-form">
                <h3><i class="fas fa-location-dot"></i> Service Location</h3>
                <div class="form-group">
                    <label>Full Address <span style="color:#ef4444">*</span></label>
                    <textarea name="address" rows="3"
                        placeholder="e.g. 123 Main Street, Barangay, City, Province"
                        required><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Special Notes (optional)</label>
                    <textarea name="notes" rows="2"
                        placeholder="Any special instructions for our team..."><?= htmlspecialchars($_POST['notes'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Payment -->
            <div class="appt-form">
                <h3><i class="fas fa-credit-card"></i> Payment Method</h3>
                <div class="payment-options">
                    <div class="pay-option selected" onclick="selectPay('cash', this)">
                        <i class="fas fa-money-bill-wave"></i>
                        Cash
                    </div>
                    <div class="pay-option" onclick="selectPay('gcash', this)">
                        <i class="fas fa-mobile-screen"></i>
                        GCash
                    </div>
                    <div class="pay-option" onclick="selectPay('card', this)">
                        <i class="fas fa-credit-card"></i>
                        Card
                    </div>
                </div>
                <input type="hidden" name="payment_method" id="payment_method" value="cash">
            </div>

            <button type="submit" class="btn-checkout" style="background:linear-gradient(135deg,var(--blue),var(--blue-dark));">
                <i class="fas fa-check-circle"></i> Confirm Booking — ₱<?= number_format($total, 2) ?>
            </button>

        </form>

        <!-- RIGHT: Order Summary -->
        <div>
            <div class="cart-summary" style="position:sticky; top:90px;">
                <h3 style="margin-bottom:16px; font-size:1rem; color:var(--cyan);">
                    <i class="fas fa-receipt"></i> Order Summary
                </h3>

                <?php foreach ($cart_items as $item): ?>
                <div class="summary-row" style="font-size:0.9rem;">
                    <span><?= htmlspecialchars($item['name']) ?> × <?= $item['quantity'] ?></span>
                    <span>₱<?= number_format($item['subtotal'], 2) ?></span>
                </div>
                <?php endforeach; ?>

                <div class="summary-row summary-total">
                    <span>Total</span>
                    <span>₱<?= number_format($total, 2) ?></span>
                </div>

                <a href="cart.php" style="display:block; text-align:center; margin-top:14px; color:var(--text-muted); font-size:0.85rem;">
                    <i class="fas fa-arrow-left"></i> Edit Cart
                </a>
            </div>
        </div>

    </div>
    <?php endif; ?>

</main>

<script>
function selectPay(method, el) {
    document.querySelectorAll('.pay-option').forEach(o => o.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('payment_method').value = method;
}

// Account dropdown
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
