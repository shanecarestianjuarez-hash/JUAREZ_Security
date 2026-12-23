<?php
$userName = current_user_name();
$userType = current_user_type();
$active = basename($_SERVER["PHP_SELF"]);
function nav_link($href, $label, $active) {
    $cls = $active === $href ? ' style="font-weight:bold;text-decoration:underline"' : '';
    return "<a href=\"$href\"$cls>$label</a>";
}
?>
<div style="padding:10px;border-bottom:1px solid #ccc;margin-bottom:16px;font-family:Arial,sans-serif;">
    <strong>FarmFresh</strong>
    &nbsp;|&nbsp;
    <?php echo nav_link('dashboard.php', 'Dashboard', $active); ?>
    <?php if ($userType === "Farmer"): ?>
        &nbsp;|&nbsp; <?php echo nav_link('my_products.php', 'My Products', $active); ?>
        &nbsp;|&nbsp; <?php echo nav_link('farmer_orders.php', 'Orders', $active); ?>
    <?php else: ?>
        &nbsp;|&nbsp; <?php echo nav_link('marketplace.php', 'Marketplace', $active); ?>
        &nbsp;|&nbsp; <?php echo nav_link('cart.php', 'Cart', $active); ?>
        &nbsp;|&nbsp; <?php echo nav_link('orders.php', 'My Orders', $active); ?>
    <?php endif; ?>
    <span style="float:right;">
        <?php echo h($userName); ?> (<?php echo h($userType); ?>)
        &nbsp;|&nbsp; <a href="logout.php">Logout</a>
    </span>
</div>
