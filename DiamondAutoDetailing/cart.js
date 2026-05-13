// ============================================
// Diamond Auto Detailing - Cart JS
// ============================================

// Show toast notification
function showToast(icon, message) {
    const toast   = document.getElementById('toast');
    const toastIcon = document.getElementById('toast-icon');
    const toastMsg  = document.getElementById('toast-msg');
    if (!toast) return;
    toastIcon.textContent = icon;
    toastMsg.textContent  = message;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3000);
}

// Update cart quantity from cart.php
function updateQty(cartId, delta) {
    const qtyEl  = document.getElementById('qty-' + cartId);
    const subEl  = document.getElementById('sub-' + cartId);
    if (!qtyEl) return;

    let current = parseInt(qtyEl.textContent);
    let newQty  = current + delta;
    if (newQty < 1) newQty = 1;
    if (newQty > 10) newQty = 10;

    fetch('ajax_cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=update&cart_id=${cartId}&qty=${newQty}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            qtyEl.textContent = newQty;
            if (subEl) subEl.textContent = data.subtotal;
            updateCartBadge(data.cart_count);
            recalcTotal();
        }
    });
}

// Remove item from cart
function removeItem(cartId, row) {
    fetch('ajax_cart.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=remove&cart_id=${cartId}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const el = document.getElementById('cart-row-' + cartId);
            if (el) {
                el.style.opacity = '0';
                el.style.transform = 'translateX(30px)';
                el.style.transition = 'all 0.3s';
                setTimeout(() => {
                    el.remove();
                    recalcTotal();
                    checkEmpty();
                }, 300);
            }
            updateCartBadge(data.cart_count);
            showToast('🗑️', 'Item removed from Services');
        }
    });
}

// Update badge count in nav
function updateCartBadge(count) {
    const badge = document.getElementById('cart-badge');
    if (!badge) return;
    badge.textContent = count;
    if (count == 0) {
        badge.classList.add('hidden');
    } else {
        badge.classList.remove('hidden');
    }
}

// Recalculate order total on cart page
function recalcTotal() {
    let total = 0;
    document.querySelectorAll('.row-subtotal').forEach(el => {
        const val = parseFloat(el.getAttribute('data-price') || 0);
        const cartId = el.getAttribute('data-cart-id');
        const qtyEl  = document.getElementById('qty-' + cartId);
        if (qtyEl) {
            const qty = parseInt(qtyEl.textContent);
            const sub = val * qty;
            el.textContent = '₱' + sub.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            total += sub;
        }
    });
    const totalEl = document.getElementById('cart-total');
    if (totalEl) {
        totalEl.textContent = '₱' + total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }
}

// Show empty state if no items
function checkEmpty() {
    const rows = document.querySelectorAll('.cart-item-row');
    if (rows.length === 0) {
        const tableWrap = document.getElementById('cart-table-wrap');
        if (tableWrap) {
            tableWrap.innerHTML = `
                <div class="cart-empty">
                    <div class="empty-icon">🚗</div>
                    <h3>Your cart is empty</h3>
                    <p>Browse our services and add items to your cart.</p>
                    <a href="index.php#services" class="btn-primary" style="margin-top:20px;display:inline-block;">View Services</a>
                </div>`;
        }
        const summaryEl = document.getElementById('cart-summary-box');
        if (summaryEl) summaryEl.style.display = 'none';
    }
}

// Payment method selector (appointment page)
function selectPayment(el) {
    document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('selected'));
    el.classList.add('selected');
    el.querySelector('input[type="radio"]').checked = true;
}

// Time slot selector (appointment page)
function selectTime(el) {
    document.querySelectorAll('.time-slot').forEach(t => t.classList.remove('selected'));
    el.classList.add('selected');
    document.getElementById('selected_time').value = el.getAttribute('data-time');
}
