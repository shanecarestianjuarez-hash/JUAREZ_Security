FarmFresh Proto 2 (designed prototype)
======================================
Goal: same core flow as Proto 1, but with the FarmFresh UI/design applied.

Included
- FarmFresh branded login/register page (auth.css), landscape/crate visuals, Outfit font
- Shared app design (dashboard.css) for dashboard + marketplace/cart/orders/farmer pages
- Shared UI components: nav_ff.php, sprite.php icons, flash.php messages
- Responsive layout for mobile
- Core marketplace flow (same as Proto 1)

Not included yet (added in final "insecurities")
- No CAPTCHA, OTP/email verification, forgot-password
- No lockout/IP blocking/idle timeout policy
- No security questions / extended profile fields

Setup
1. Put folder in C:\xampp\htdocs\farmfreshProto2
2. Start Apache + MySQL in XAMPP
3. Import database.sql in phpMyAdmin
4. Open http://localhost/farmfreshProto2/index.php
