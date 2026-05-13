<?php
session_start();
require 'db.php';

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$uid = (int) $_SESSION['user_id'];

// Get cart items with service details
$cart_items = $conn->query("
    SELECT c.id as cart_id, c.quantity, s.name, s.description, s.price, s.category
    FROM cart c
    JOIN services s ON c.service_id = s.id
    WHERE c.user_id = $uid
    ORDER BY c.added_at DESC
");

// Calculate total
$total = 0;
$items = [];
while ($row = $cart_items->fetch_assoc()) {
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    $items[] = $row;
}

$cart_count = count($items);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart — Diamond Auto Detailing</title>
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
            <a href="cart.php" class="nav-icon-btn" title="Cart" style="border-color:var(--blue);">
                <i class="fas fa-car"></i>
                <?php if ($cart_count > 0): ?>
                    <span class="badge"><?= $cart_count ?></span>
                <?php endif; ?>
            </a>
            <div class="account-dropdown">
                <button class="nav-icon-btn account-btn" title="Account">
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
    <h1 class="page-title"><i class="fas fa-car"></i> My Services & Billing</h1>

    <?php if (empty($items)): ?>
        <!-- Empty Cart -->
        <div class="empty-cart">
            <i class="fas fa-car"></i>
            <h3>Your Services is empty</h3>
            <p>Browse our services and add them to your Package</p>
            <a href="index.php#services"><i class="fas fa-arrow-left"></i> Browse Services</a>
        </div>

    <?php else: ?>
        <!-- Cart Table -->
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="cart-body">
                <?php foreach ($items as $item): ?>
                <tr id="row-<?= $item['cart_id'] ?>">
                    <td>
                        <strong><?= htmlspecialchars($item['name']) ?></strong>
                        <br>
                        <small style="color:var(--text-muted)"><?= htmlspecialchars($item['description']) ?></small>
                    </td>
                    <td>
                        <span style="text-transform:capitalize; color:var(--text-muted)">
                            <?= htmlspecialchars($item['category']) ?>
                        </span>
                    </td>
                    <td style="color:var(--cyan); font-weight:700;">
                        ₱<?= number_format($item['price'], 2) ?>
                    </td>
                    <td>
                        <div class="qty-controls">
                            <button class="qty-btn" onclick="updateQty(<?= $item['cart_id'] ?>, -1)">−</button>
                            <span class="qty-num" id="qty-<?= $item['cart_id'] ?>"><?= $item['quantity'] ?></span>
                            <button class="qty-btn" onclick="updateQty(<?= $item['cart_id'] ?>, 1)">+</button>
                        </div>
                    </td>
                    <td style="font-weight:700;" id="sub-<?= $item['cart_id'] ?>">
                        ₱<?= number_format($item['subtotal'], 2) ?>
                    </td>
                    <td>
                        <button class="btn-remove" onclick="removeItem(<?= $item['cart_id'] ?>)">
                            <i class="fas fa-trash"></i> Remove
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Billing Summary -->
        <div class="cart-summary">
            <h3 style="margin-bottom:16px; font-size:1.1rem; color:var(--cyan);">
                <i class="fas fa-receipt"></i> Billing Summary
            </h3>

            <div class="summary-row">
                <span>Services (<?= $cart_count ?> items)</span>
                <span id="subtotal-display">₱<?= number_format($total, 2) ?></span>
            </div>
            <div class="summary-row">
                <span>Service Fee</span>
                <span style="color:#22c55e">Free</span>
            </div>
            <div class="summary-row summary-total">
                <span>Total Amount</span>
                <span id="total-display">₱<?= number_format($total, 2) ?></span>
            </div>

            <a href="appointment.php" class="btn-checkout">
                <i class="fas fa-calendar-check"></i> Proceed to Book Appointment
            </a>

            <a href="index.php#services" style="display:block; text-align:center; margin-top:14px; color:var(--text-muted); font-size:0.9rem;">
                <i class="fas fa-plus"></i> Add More Services
            </a>
        </div>
    <?php endif; ?>
</main>

<div id="toast" class="toast"></div>

<script>
// Prices from PHP
const prices = {
    <?php foreach ($items as $item): ?>
    <?= $item['cart_id'] ?>: <?= $item['price'] ?>,
    <?php endforeach; ?>
};

function updateQty(cartId, change) {
    const qtyEl = document.getElementById('qty-' + cartId);
    let qty = parseInt(qtyEl.textContent) + change;
    if (qty < 1) qty = 1;
    qtyEl.textContent = qty;

    // Update subtotal display
    const sub = prices[cartId] * qty;
    document.getElementById('sub-' + cartId).textContent = '₱' + sub.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');

    // Recalculate total
    recalcTotal();

    // Send to server
    fetch('ajax_cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'action=update&cart_id=' + cartId + '&qty=' + qty
    });
}

function removeItem(cartId) {
    if (!confirm('Remove this service from Services?')) return;

    fetch('ajax_cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'action=remove&cart_id=' + cartId
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const row = document.getElementById('row-' + cartId);
            row.style.opacity = '0';
            row.style.transition = 'opacity 0.3s';
            setTimeout(() => {
                row.remove();
                delete prices[cartId];
                recalcTotal();
                // Reload if empty
                if (Object.keys(prices).length === 0) location.reload();
            }, 300);
            showToast('🗑️ removed from Services');
        }
    });
}

function recalcTotal() {
    let total = 0;
    Object.keys(prices).forEach(id => {
        const qty = parseInt(document.getElementById('qty-' + id)?.textContent || 0);
        total += prices[id] * qty;
    });
    const formatted = '₱' + total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    document.getElementById('total-display').textContent    = formatted;
    document.getElementById('subtotal-display').textContent = formatted;
}

function showToast(msg) {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 3000);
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
