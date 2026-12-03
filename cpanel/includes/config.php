<?php
// Ventron Mechanical Systems Ltd — cPanel (PHP + MySQL) config
// Copy this to production values. On cPanel, edit directly or set via
// environment. Upload this whole `cpanel/` folder contents to public_html.

define('APP_NAME', 'Ventron Mechanical Systems Ltd');
define('APP_TAGLINE', 'Your Vision, Our Engineering.');

// --- Database (cPanel MySQL) ---
// Create DB + user in cPanel > MySQL Databases, then import database/schema.sql
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'ventron1_ventron_db');
define('DB_USER', getenv('DB_USER') ?: 'ventron1_ventronadmin');
define('DB_PASS', getenv('DB_PASS') ?: 'Nairobi@2026!');
define('DB_CHARSET', 'utf8mb4');

// --- Site ---
define('SITE_URL', rtrim(getenv('SITE_URL') ?: 'https://ventronltd.co.ke', '/'));
define('ADMIN_EMAIL', getenv('ADMIN_EMAIL') ?: 'admin@ventronltd.com');
// Used only to bootstrap the first SUPER_ADMIN + allow first-login provisioning.
// Change immediately after login (Admin > Settings > Change password).
define('ADMIN_PASSWORD', getenv('ADMIN_PASSWORD') ?: 'Nairobi@2026!');
define('EMAIL_FROM', getenv('EMAIL_FROM') ?: 'info@ventronltd.com');

// --- SMTP (cPanel Email / external SMTP) ---
define('SMTP_HOST', getenv('SMTP_HOST') ?: '');
define('SMTP_PORT', (int)(getenv('SMTP_PORT') ?: 587));
define('SMTP_USER', getenv('SMTP_USER') ?: '');
define('SMTP_PASS', getenv('SMTP_PASS') ?: '');

// --- Contact ---
define('SITE_EMAIL', 'info@ventronltd.com');
define('SITE_PHONE', '+254 180 707 774');
define('SITE_PHONE_HREF', 'tel:+254180707774');
define('SITE_WHATSAPP', 'https://wa.me/254180707774');
define('SITE_ADDRESS', 'Nairobi, Kenya');

// --- Uploads ---
define('UPLOAD_DIR', __DIR__ . '/../uploads');
define('UPLOAD_URL', SITE_URL . '/uploads');
define('MAX_UPLOAD_MB', 10);
define('ALLOWED_EXT', ['pdf','docx','xlsx','xls','dwg','dxf','png','jpg','jpeg','webp']);

// --- Security ---
// Generate once: openssl rand -base64 32
define('APP_SECRET', getenv('APP_SECRET') ?: 'change-this-to-a-long-random-string');

date_default_timezone_set('Africa/Nairobi');
