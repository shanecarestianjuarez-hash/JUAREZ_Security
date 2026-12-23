FarmFresh Proto 1 (first working prototype)
===========================================
Goal: make the core marketplace flow work end-to-end with minimal code and plain UI.

Included
- Basic auth: register, login, logout, session guard (includes/auth.php)
- Roles: Farmer and Customer
- Farmer: add/edit/delete/list products, view/update order item statuses
- Customer: browse marketplace, cart, checkout, order history
- Database: 4 core tables only (users, products, orders, order_items)

Not included (added in later steps)
- No FarmFresh branding/theme, no images/fonts
- No CAPTCHA, OTP/email verification, forgot-password
- No lockout/IP blocking/idle timeout
- No extra profile/security fields

Setup
1. Put folder in C:\xampp\htdocs\farmfreshProto1
2. Start Apache + MySQL in XAMPP
3. Import database.sql in phpMyAdmin
4. Open http://localhost/farmfreshProto1/index.php
