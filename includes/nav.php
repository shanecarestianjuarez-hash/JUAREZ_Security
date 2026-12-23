<?php
// Expects session_start() + auth.php already included.
// Optional $active variable (string) highlights the current nav link.
$active = $active ?? "";
$isFarmer = current_user_type() === "Farmer";
$cartCount = 0;
if (!$isFarmer && isset($_SESSION["cart"]) && is_array($_SESSION["cart"])) {
    foreach ($_SESSION["cart"] as $item) {
        $cartCount += (int)($item["quantity"] ?? 0);
    }
}
?>
<nav class="topnav">
    <a class="brand" href="dashboard.php"><svg class="leaf-logo nav-leaf" viewBox="0 0 64 64" aria-hidden="true"><path d="M32 58V30" stroke="#2e7d32" stroke-width="4" stroke-linecap="round" fill="none"/><path d="M32 34C32 20 22 10 8 10c0 14 8 24 24 24z" fill="#43a047"/><path d="M32 28C32 16 40 6 56 6c0 14-8 22-24 22z" fill="#2e7d32"/><path d="M32 34C26 28 20 22 12 14" stroke="#c8e6c9" stroke-width="2" fill="none" stroke-linecap="round"/></svg> FarmFresh</a>
    <div class="nav-links">
        <a href="dashboard.php" class="<?php echo $active === 'dashboard' ? 'active' : ''; ?>">Dashboard</a>
        <?php if ($isFarmer): ?>
            <a href="my_products.php" class="<?php echo $active === 'my_products' ? 'active' : ''; ?>">My Products</a>
            <a href="farmer_orders.php" class="<?php echo $active === 'farmer_orders' ? 'active' : ''; ?>">Orders Received</a>
        <?php else: ?>
            <a href="marketplace.php" class="<?php echo $active === 'marketplace' ? 'active' : ''; ?>">Marketplace</a>
            <a href="cart.php" class="<?php echo $active === 'cart' ? 'active' : ''; ?>">Cart<?php if ($cartCount > 0): ?> <span class="badge"><?php echo (int)$cartCount; ?></span><?php endif; ?></a>
            <a href="orders.php" class="<?php echo $active === 'orders' ? 'active' : ''; ?>">My Orders</a>
        <?php endif; ?>
    </div>
    <div class="nav-user">
        <span><?php echo h(current_user_name()); ?> <small>(<?php echo h(current_user_type()); ?>)</small></span>
        <a href="logout.php" class="logout-link"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
</nav>
