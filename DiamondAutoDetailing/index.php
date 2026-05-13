<?php
session_start();
require 'db.php';

// Get all services from database
$car_services   = $conn->query("SELECT * FROM services WHERE category = 'car'   ORDER BY id ASC");
$moto_services  = $conn->query("SELECT * FROM services WHERE category = 'motorcycle' ORDER BY id ASC");

// Get cart count for logged-in user
$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $res = $conn->query("SELECT SUM(quantity) as total FROM cart WHERE user_id = $uid");
    $row = $res->fetch_assoc();
    $cart_count = $row['total'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diamond Auto Detailing</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- ══════════════════ NAVBAR ══════════════════ -->
<header>
    <nav class="navbar">

        <!-- LEFT: Logo + Brand -->
        <div class="nav-left">
            <img src="public/Logo.jpg" class="nav-logo" alt="Diamond Auto Logo">
            <span class="brand-name">Diamond Auto Detailing</span>
        </div>

        <!-- CENTER: Nav Links -->
        <ul class="nav-links">
            <li><a href="#about">About</a></li>
            <li><a href="#services">Services</a></li>
        </ul>

        <!-- RIGHT: Sign Up + Cart + Account -->
        <div class="nav-right">

            <?php if (!isset($_SESSION['user_id'])): ?>
                <!-- Not logged in: show Sign Up button -->
                <a href="register.php" class="btn-signup">Sign Up</a>
            <?php endif; ?>

            <!-- Cart Icon -->
            <a href="cart.php" class="nav-icon-btn" title="Cart">
                <i class="fas fa-car"></i>
                <?php if ($cart_count > 0): ?>
                    <span class="badge"><?= $cart_count ?></span>
                <?php endif; ?>
            </a>

            <!-- Account Icon -->
            <?php if (isset($_SESSION['user_id'])): ?>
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
                        <a href="cart.php"><i class="fas fa-shopping-cart"></i> My Services</a>
                        <a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="login.php" class="nav-icon-btn" title="Login">
                    <i class="fas fa-user-circle"></i>
                </a>
            <?php endif; ?>

        </div>
    </nav>
</header>

<!-- ══════════════════ HERO ══════════════════ -->
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <img src="public/Logo.jpg" class="hero-logo" alt="Logo">
        <h1>Diamond Auto Detailing</h1>
        <p>Premium Car Care You Can Trust</p>
        <a href="#services" class="btn-hero">View Our Services</a>
    </div>
</section>

<!-- ══════════════════ SERVICES ══════════════════ -->
<section id="services" class="services-section">
    <h2 class="section-title">Our Services</h2>
    <p class="section-sub">Professional detailing for cars and motorcycles</p>

    <!-- Tabs -->
    <div class="tab-buttons">
        <button class="tab-btn active" onclick="showTab('cars', this)">
            <i class="fas fa-car"></i> Car Services
        </button>
        <button class="tab-btn" onclick="showTab('motos', this)">
            <i class="fas fa-motorcycle"></i> Motorcycle Services
        </button>
    </div>

    <!-- Car Services Tab -->
    <div id="tab-cars" class="tab-content active">
        <div class="services-grid">
            <?php while ($s = $car_services->fetch_assoc()): ?>
            <div class="service-card">
                <?php if ($s['is_popular']): ?>
                    <span class="popular-badge">⭐ Popular</span>
                <?php endif; ?>
                <div class="service-icon"><i class="fas fa-car"></i></div>
                <h3><?= htmlspecialchars($s['name']) ?></h3>
                <p><?= htmlspecialchars($s['description']) ?></p>
                <div class="service-footer">
                    <span class="price">₱<?= number_format($s['price'], 2) ?></span>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <button class="btn-add-cart"
                            onclick="addToCart(<?= $s['id'] ?>, this)">
                            <i class="fas fa-cart-plus"></i> Add to Services
                        </button>
                    <?php else: ?>
                        <a href="login.php" class="btn-add-cart">
                            <i class="fas fa-lock"></i> Login to Book
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Motorcycle Services Tab -->
    <div id="tab-motos" class="tab-content">
        <div class="services-grid">
            <?php while ($s = $moto_services->fetch_assoc()): ?>
            <div class="service-card">
                <?php if ($s['is_popular']): ?>
                    <span class="popular-badge">⭐ Popular</span>
                <?php endif; ?>
                <div class="service-icon"><i class="fas fa-motorcycle"></i></div>
                <h3><?= htmlspecialchars($s['name']) ?></h3>
                <p><?= htmlspecialchars($s['description']) ?></p>
                <div class="service-footer">
                    <span class="price">₱<?= number_format($s['price'], 2) ?></span>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <button class="btn-add-cart"
                            onclick="addToCart(<?= $s['id'] ?>, this)">
                            <i class="fas fa-cart-plus"></i> Add to Services
                        </button>
                    <?php else: ?>
                        <a href="login.php" class="btn-add-cart">
                            <i class="fas fa-lock"></i> Login to Book
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- ══════════════════ ABOUT ══════════════════ -->
<section id="about" class="about-section">
    <div class="about-inner">
        <h2>About Us</h2>
        <p>
            Diamond Auto Detailing provides professional car and motorcycle detailing services.
            We use premium products and modern techniques to make your vehicle look brand new again.
            Our team of skilled detailers is dedicated to delivering exceptional results every time.
        </p>
        <div class="about-stats">
            <div class="stat">
                <h3>500+</h3>
                <p>Happy Customers</p>
            </div>
            <div class="stat">
                <h3>16+</h3>
                <p>Services Offered</p>
            </div>
            <div class="stat">
                <h3>5★</h3>
                <p>Average Rating</p>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════ FOOTER ══════════════════ -->
<footer class="footer">
    <p>© 2026 Diamond Auto Detailing — All Rights Reserved</p>
</footer>

<!-- ══════════════════ TOAST NOTIFICATION ══════════════════ -->
<div id="toast" class="toast"></div>

<script>
// ── Tab switching ──────────────────────────────────────────
function showTab(tab, btn) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + tab).classList.add('active');
    btn.classList.add('active');
}

// ── Add to Cart via AJAX ───────────────────────────────────
function addToCart(serviceId, btn) {
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';

    fetch('ajax_cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'action=add&service_id=' + serviceId
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            btn.innerHTML = '<i class="fas fa-check"></i> Added!';
            btn.style.background = '#22c55e';
            showToast('✅ Service added to cart!');

            // Update badge
            const badge = document.querySelector('.badge');
            if (badge) {
                badge.textContent = data.cart_count;
            } else {
                const cartBtn = document.querySelector('a[href="cart.php"] .nav-icon-btn, a[href="cart.php"]');
                if (cartBtn) {
                    const b = document.createElement('span');
                    b.className = 'badge';
                    b.textContent = data.cart_count;
                    cartBtn.appendChild(b);
                }
            }

            setTimeout(() => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-cart-plus"></i> Add to Services';
                btn.style.background = '';
            }, 2000);
        } else {
            showToast('❌ ' + data.message);
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-cart-plus"></i> Add to Services';
        }
    })
    .catch(() => {
        showToast('❌ Something went wrong. Please try again.');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-cart-plus"></i> Add to Services';
    });
}

// ── Toast Notification ─────────────────────────────────────
function showToast(msg) {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 3000);
}

// ── Account Dropdown ───────────────────────────────────────
const accountBtn = document.querySelector('.account-btn');
if (accountBtn) {
    accountBtn.addEventListener('click', () => {
        document.querySelector('.account-dropdown').classList.toggle('open');
    });
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.account-dropdown')) {
            document.querySelector('.account-dropdown')?.classList.remove('open');
        }
    });
}
</script>

</body>
</html>
