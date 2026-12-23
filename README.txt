FarmFresh - PHP + MySQL Marketplace
=====================================

A full farmer-to-customer marketplace: accounts, product listings,
a shopping cart, checkout, and order tracking for both sides.

Pages
-----
- index.php            Login and registration
- db.php                MySQL connection
- register.php          Saves new accounts
- loginunpro.php        Checks account credentials, starts session
- logout.php            Ends the session
- dashboard.php         Stats hub (different view for Farmer vs Customer)
- includes/auth.php      Session/access-control helpers (require_login, require_type)
- includes/nav.php       Shared top navigation bar

Customer side
-------------
- marketplace.php        Browse/search active products from all farmers
- add_to_cart.php        Adds an item to the session cart
- cart.php                Review cart, adjust quantities, enter delivery info
- update_cart.php        Updates a cart item's quantity
- remove_from_cart.php   Removes an item from the cart
- checkout.php            Converts the cart into an order (transaction-safe,
                           decrements stock, snapshot-copies product data)
- orders.php               Order history with per-item status

Farmer side
-----------
- my_products.php         List/manage your own listings
- product_form.php        Add or edit a product
- product_save.php        Insert/update handler (scoped to the owning farmer)
- product_delete.php      Delete handler (scoped to the owning farmer)
- farmer_orders.php       See order items for your products, update status
- order_item_update.php   Status-update handler (scoped to the owning farmer)

Database
--------
- database.sql: creates farmfresh_db with 4 tables:
    users, products, orders, order_items
  order_items.status is tracked per line item, so each farmer only
  manages the status of items that belong to their own products.

Setup
-----
1. Start Apache and MySQL in XAMPP.
2. Put the newfarmunpro folder inside C:\xampp\htdocs\
3. Open phpMyAdmin and import database.sql.
4. If your MySQL port is not 3306, change $port in db.php.
5. Open http://localhost/newfarmunpro/index.php
6. Register one account as "Farmer" to add products, and one as
   "Customer" to browse and order.

Notes
-----
- Passwords are stored using PHP password_hash(), never plain text.
- All SQL uses prepared statements (mysqli) throughout.
- Every protected page checks session login + the correct user_type
  before running any query (see includes/auth.php).
- A previous "lab_test.php" brute-force/credential-stuffing script
  has been removed from this project.


UI UPDATE NOTES (November 18, 2026)
- Updated nature.css with the FarmFresh signature glass UI and registration layout.
- Login and registration switching uses smooth CSS transitions.
- Registration fields, validation messages, terms checkbox, and PHP requests are unchanged.
- No database schema or backend PHP logic was changed for this UI update.


FARMFRESH COMMUNITY SIGN-UP UI UPDATE
- Reworked the login/register page layout to match the supplied FarmFresh design reference.
- Added a top brand bar, dark green welcome panel, produce illustration, benefit icons, glass form panel, and responsive layout.
- Kept existing form IDs, client-side validation, AJAX request flow, PHP endpoints, and database logic.
- Phone number remains on the registration form because the existing registration handler requires it.
- CSS transitions include reduced-motion support.

FINAL REFERENCE-MATCH UPDATE
- Replaced the old mountain/lake login background with a farm-field landscape image.
- Replaced the emoji produce placeholder with a vegetable crate illustration image.
- Kept the registration phone field because the existing PHP registration flow validates it.
- No PHP endpoint, database schema, or registration/login request logic was changed.


NOVEMBER 18, 2026 - NEW REFERENCE UI (login / register page)
- index.php now uses a dedicated stylesheet, auth.css (no longer loads style.css / nature.css).
  Other pages (dashboard, marketplace, cart, etc.) are untouched.
- Layout rebuilt to match the new reference: stacked rounded fields with icons, eye-slash toggles,
  "Register as:" row with an inline dropdown (defaults to Customer), lime-glow Sign Up button,
  "or" divider, "Continue with Google" button, circular glass benefit icons over the crate.
- Font (Outfit) is bundled in fonts/ and all icons are inline SVG, so no CDN/Font Awesome is needed.
- All form IDs, validation rules and the register.php / loginunpro.php requests are unchanged.
- Phone Number is kept because register.php requires it.
- "Continue with Google" is visual only (shows a "not available yet" message) - no Google OAuth is wired up.
- The top-right button now switches label: "Login" on the register view, "Register" on the login view.


DASHBOARD UI UPDATE (November 18, 2026) - Farmer + Customer
- dashboard.php now uses a dedicated stylesheet, dashboard.css (no longer loads app.css / nature.css / Font Awesome).
- Matches the login/register design: Outfit font, farm-landscape backdrop, dark-green hero panel with lime headline + crate image,
  glass stat cards with circular icons, glass table with pill rows, lime-glow primary button.
- New includes/nav_ff.php: pill-style glass navigation used by the dashboard (includes/nav.php is untouched for the other pages).
- All PHP queries, role checks (Farmer vs Customer) and links are unchanged. No database changes.


FULL UI UPDATE (November 18, 2026) - all Farmer + Customer pages
- marketplace.php, cart.php, orders.php (Customer) and my_products.php, product_form.php, farmer_orders.php (Farmer)
  now use the same design as the login and dashboard: Outfit font, farm-landscape backdrop, dark-green page banner,
  glass panels, pill tables, lime-glow buttons, rounded inputs, circular icon buttons.
- All pages share dashboard.css (extended) and includes/nav_ff.php. They no longer load app.css, nature.css or Font Awesome.
- New shared partials: includes/sprite.php (inline SVG icons) and includes/flash.php (success/error messages).
- Responsive: tables scroll inside their panel on phones; the cart stacks into cards.
- No PHP queries, form fields, names, endpoints or database logic were changed.
- includes/nav.php, app.css, nature.css, style.css are now unused by the app pages and can be deleted.


SECURITY REQUIREMENTS UPDATE (November 24, 2026)
- All limits live in includes/security.php (username 6-20 letters/underscore only - no numbers, password min 8, name max 50, lockout tiers
  15/30/60s, OTP 5 min, idle timeout 15 min, IP block 10 failures / 10 min, forgot-link after 2 failures).
- NEW DATABASE TABLES/COLUMN: fresh install -> import database.sql. Import database.sql (the only SQL file; it is complete).
- register.php: Username + 3 different authentication questions (answers stored hashed).
- loginunpro.php: login by email OR username; per-account lockouts; per-IP block.
- forgot_password.php: OTP -> authentication questions -> new password.
- includes/auth.php: 15-minute idle timeout on every protected page.
- The question bank is SECURITY_QUESTIONS in includes/security.php (replace with the Section 5 list).
- OTP_DELIVERY = 'screen' shows the code on the page (no mail server on XAMPP). Use 'mail' on a real server.
- Layout, colors, other pages and all other features are unchanged.


CAPTCHA + EMAILED OTP UPDATE (November 26, 2026)
- CAPTCHA: captcha.php draws the image, includes/captcha.php checks it. Required on Login, Register and
  "Forgot password > Send Code". The answer stays in the server session, is single-use and expires in 5 minutes.
  Needs the GD extension (enabled by default in XAMPP).
- OTP now goes ONLY to the email the user registered with. It is no longer returned to or shown on the page.
- To make email work, fill in includes/mail_config.php (SMTP host, user, app password). For Gmail use an
  App Password (needs 2-Step Verification), not your normal password.
- Email errors are written to mail_error.log (not shown to visitors). Delete that file after fixing.
- If you moved to a real host, make sure outgoing SMTP (port 587/465) is allowed.


EMAIL OTP ON LOGIN + REGISTRATION, PASSWORD STRENGTH (November 27, 2026)
- Login: after the correct email/username + password + CAPTCHA, a 6-digit code is emailed. The session is only
  created after the code is entered (otp.php). Wrong password never reaches the OTP step.
- Registration: the form is validated, then a code is emailed to the address being registered. The account is
  only created in the database after the code is verified (nothing is saved before that).
- Rules (includes/security.php + includes/otp.php): code expires in 5 min, 5 wrong tries, resend every 30 s,
  max 3 resends. A new code invalidates the old one. Wrong codes also count toward the per-IP block.
- Codes are stored hashed in the PHP session - NO database changes / migration needed.
- New files: otp.php (verify/resend endpoint), includes/otp.php (helpers).
  Changed: loginunpro.php, register.php, includes/mailer.php, index.php, auth.css.
- Register form: live Weak / Medium / Strong indicator under the password box (index.php, passwordStrength()).
  It is advisory; the existing minimum (8 chars, letter + number) is still what the server enforces.
- Needs working SMTP in includes/mail_config.php. If email is not configured, login and registration show an
  error instead of letting users through without a code.


REGISTRATION DETAILS, LOGIN ATTEMPTS BANNER, RESEND IN RESET PASSWORD (December 1, 2026)
- Register: new required fields Age (18-120), Purok and Barangay (max 50 chars). Limits are in includes/security.php
  (AGE_MIN, AGE_MAX, PLACE_MAX). Saved to new users columns age, purok, barangay after the email code is verified.
- DATABASE: import database.sql (the only SQL file; it is complete). If an old farmfresh_db exists, drop it first.
- Login: a banner above the form shows "Only 3 attempts allowed. N attempts left" with 3 dots, then a live
  countdown (e.g. 0:15 + progress bar) while locked. Server sends attempts_left / max_attempts (loginunpro.php).
- Reset Password: step 2 now has "Resend code" (30 s wait, max 3 resends, new code invalidates the old one).
  Handled by action=resend in forgot_password.php; no CAPTCHA re-entry needed.
- Changed: index.php, auth.css, register.php, otp.php, loginunpro.php, forgot_password.php, includes/security.php,
  database.sql.


GENDER IN REGISTRATION (December 10, 2026)
- Register: new required Gender dropdown (Male / Female / Prefer not to say), next to Age. Purok and Barangay moved to their own row.
- Saved to new users column gender after the email code is verified.
- DATABASE: existing databases need:  ALTER TABLE users ADD COLUMN gender VARCHAR(20) NULL AFTER age;
  (or drop farmfresh_db and re-import database.sql).
- Changed: index.php, register.php, otp.php, includes/security.php, database.sql.
