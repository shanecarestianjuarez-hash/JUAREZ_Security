<?php
// Dashboard-style navigation (matches the login / register design).
// Expects session_start() + auth.php already included. Optional $active string.
$active = $active ?? "";
$isFarmer = current_user_type() === "Farmer";
$cartCount = 0;
if (!$isFarmer && isset($_SESSION["cart"]) && is_array($_SESSION["cart"])) {
    foreach ($_SESSION["cart"] as $item) { $cartCount += (int)($item["quantity"] ?? 0); }
}
$ffName = current_user_name();
$ffInitial = function_exists("mb_substr") ? mb_strtoupper(mb_substr($ffName, 0, 1)) : strtoupper(substr($ffName, 0, 1));
?>
<header class="ff-topbar">
    <a class="ff-brand" href="dashboard.php" aria-label="FarmFresh dashboard">
        <svg class="ff-brand-mark" aria-hidden="true"><use href="#logo-mark"/></svg>
        <span>Farm<span>Fresh</span></span>
    </a>

    <nav class="ff-nav" aria-label="Main">
        <a href="dashboard.php" class="<?php echo $active === 'dashboard' ? 'active' : ''; ?>"><svg class="ic ic-sm" aria-hidden="true"><use href="#i-home"/></svg> Dashboard</a>
        <?php if ($isFarmer): ?>
            <a href="my_products.php" class="<?php echo $active === 'my_products' ? 'active' : ''; ?>"><svg class="ic ic-sm" aria-hidden="true"><use href="#i-sprout"/></svg> My Products</a>
            <a href="farmer_orders.php" class="<?php echo $active === 'farmer_orders' ? 'active' : ''; ?>"><svg class="ic ic-sm" aria-hidden="true"><use href="#i-inbox"/></svg> Orders Received</a>
        <?php else: ?>
            <a href="marketplace.php" class="<?php echo $active === 'marketplace' ? 'active' : ''; ?>"><svg class="ic ic-sm" aria-hidden="true"><use href="#i-store"/></svg> Marketplace</a>
            <a href="cart.php" class="<?php echo $active === 'cart' ? 'active' : ''; ?>"><svg class="ic ic-sm" aria-hidden="true"><use href="#i-cart"/></svg> Cart<?php if ($cartCount > 0): ?> <span class="badge"><?php echo (int)$cartCount; ?></span><?php endif; ?></a>
            <a href="orders.php" class="<?php echo $active === 'orders' ? 'active' : ''; ?>"><svg class="ic ic-sm" aria-hidden="true"><use href="#i-receipt"/></svg> My Orders</a>
        <?php endif; ?>
    </nav>

    <div class="ff-user">
        <span class="ff-user-chip">
            <span class="ff-avatar" aria-hidden="true"><?php echo h($ffInitial); ?></span>
            <span><?php echo h($ffName); ?><small><?php echo h(current_user_type()); ?></small></span>
        </span>
        <a href="logout.php" class="ff-pill-link"><svg class="ic ic-sm" aria-hidden="true"><use href="#i-logout"/></svg> Logout</a>
    </div>
</header>
