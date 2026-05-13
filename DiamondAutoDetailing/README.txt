============================================
  DIAMOND AUTO DETAILING - SETUP GUIDE
============================================

REQUIREMENTS:
  - XAMPP (Apache + MySQL + PHP 7.4+)
  - Place the "diamond_auto" folder inside:
    C:\xampp\htdocs\diamond_auto\

--------------------------------------------
STEP 1 — COPY YOUR LOGO
--------------------------------------------
  Put your Logo.jpg inside:
    diamond_auto/image/Logo.jpg

  (Create the "image" folder if it doesn't exist)

--------------------------------------------
STEP 2 — START XAMPP
--------------------------------------------
  Open XAMPP Control Panel
  Start: Apache  ✅
  Start: MySQL   ✅

--------------------------------------------
STEP 3 — IMPORT DATABASE
--------------------------------------------
  1. Open your browser → http://localhost/phpmyadmin
  2. Click "New" in the left sidebar
  3. Create database named: diamond_auto
  4. Click on "diamond_auto" database
  5. Click "Import" tab
  6. Choose file: diamond_auto/sql/diamond_auto.sql
  7. Click "Go" / "Import"

  ✅ This creates all tables and seeds services automatically.

--------------------------------------------
STEP 4 — OPEN THE WEBSITE
--------------------------------------------
  http://localhost/diamond_auto/

--------------------------------------------
FILE STRUCTURE:
--------------------------------------------
  diamond_auto/
  ├── index.php          → Main homepage
  ├── login.php          → Login page
  ├── register.php       → Sign up page
  ├── logout.php         → Logout handler
  ├── cart.php           → Cart & Billing page
  ├── appointment.php    → Book appointment
  ├── appointments.php   → My appointments history
  ├── ajax_cart.php      → AJAX cart API
  ├── db.php             → Database connection
  ├── style.css          → All styles
  ├── cart.js            → Cart JS functions
  ├── image/
  │   └── Logo.jpg       → Your logo (ADD THIS!)
  └── sql/
      └── diamond_auto.sql → Database schema + seed data

--------------------------------------------
DATABASE TABLES:
--------------------------------------------
  users              → Registered accounts
  services           → All 16 services with prices
  cart               → Shopping cart items per user
  appointments       → Booked appointments
  appointment_items  → Services per appointment

--------------------------------------------
FEATURES:
--------------------------------------------
  ✅ Beautiful dark navy theme with blue accents
  ✅ Account icon (top-right) with dropdown menu
  ✅ Cart icon with live item count badge
  ✅ "Sign Up" button in navbar
  ✅ About & Services nav links preserved
  ✅ Car + Motorcycle tabbed services
  ✅ Add to Cart with AJAX (no page reload)
  ✅ Cart page with qty controls + billing summary
  ✅ Appointment booking with date/time/address
  ✅ Payment method: Cash / GCash / Card
  ✅ My Appointments history with status badges
  ✅ Secure login with password hashing
  ✅ Session-based authentication
  ✅ Responsive mobile layout

============================================
