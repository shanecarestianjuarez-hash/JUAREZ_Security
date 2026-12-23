<?php
session_start();
require_once "db.php";
require_once "includes/auth.php";
require_login();

$userType = current_user_type();
$userId = current_user_id();

if ($userType === "Farmer") {
    $productCount = $conn->query("SELECT COUNT(*) c FROM products WHERE farmer_id = " . (int)$userId)->fetch_assoc()["c"];
    $pendingCount = $conn->query("SELECT COUNT(*) c FROM order_items WHERE farmer_id = " . (int)$userId . " AND status = 'pending'")->fetch_assoc()["c"];
    $revenueRow = $conn->query("SELECT COALESCE(SUM(subtotal),0) r FROM order_items WHERE farmer_id = " . (int)$userId . " AND status = 'fulfilled'")->fetch_assoc();
    $revenue = $revenueRow["r"];

    $recent = $conn->query(
        "SELECT oi.order_item_id, oi.product_name, oi.quantity, oi.subtotal, oi.status, o.created_at, u.full_name AS customer_name
         FROM order_items oi
         JOIN orders o ON o.order_id = oi.order_id
         JOIN users u ON u.user_id = o.customer_id
         WHERE oi.farmer_id = " . (int)$userId . "
         ORDER BY o.created_at DESC LIMIT 5"
    );
} else {
    $orderCount = $conn->query("SELECT COUNT(*) c FROM orders WHERE customer_id = " . (int)$userId)->fetch_assoc()["c"];
    $cartCount = 0;
    if (isset($_SESSION["cart"]) && is_array($_SESSION["cart"])) {
        foreach ($_SESSION["cart"] as $item) { $cartCount += (int)($item["quantity"] ?? 0); }
    }
    $productAvailable = $conn->query("SELECT COUNT(*) c FROM products WHERE status = 'active' AND quantity_available > 0")->fetch_assoc()["c"];

    $recent = $conn->query(
        "SELECT o.order_id, o.total_amount, o.created_at
         FROM orders o WHERE o.customer_id = " . (int)$userId . "
         ORDER BY o.created_at DESC LIMIT 5"
    );
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FarmFresh</title>
    <link rel="stylesheet" href="dashboard.css?v=20261118">
</head>
<body class="dashboard-page">

<?php include "includes/sprite.php"; ?>

<?php $active = "dashboard"; include "includes/nav_ff.php"; ?>

<main class="ff-shell">

    <!-- Hero / welcome (same look as the login welcome panel) -->
    <section class="ff-hero" aria-labelledby="dashTitle">
        <svg class="ff-float ff-float-1" aria-hidden="true"><use href="#leaf-float"/></svg>
        <svg class="ff-float ff-float-2" aria-hidden="true"><use href="#leaf-float"/></svg>
        <div class="ff-hero-text">
            <span class="ff-eyebrow"><svg class="ic ic-sm" aria-hidden="true"><use href="#i-sprout"/></svg> <?php echo $userType === "Farmer" ? "Farmer Dashboard" : "Customer Dashboard"; ?></span>
            <h1 id="dashTitle">Welcome back,<br><span><?php echo h(current_user_name()); ?></span></h1>
            <p><?php echo $userType === "Farmer" ? "Here's how your farm stall is doing." : "Fresh picks from local farmers, ready when you are."; ?></p>
            <div class="ff-swoosh" aria-hidden="true"></div>
            <?php if ($userType === "Farmer"): ?>
                <a class="main-button" href="product_form.php"><svg class="ic" aria-hidden="true"><use href="#i-plus"/></svg> Add Product</a>
            <?php else: ?>
                <a class="main-button" href="marketplace.php"><svg class="ic" aria-hidden="true"><use href="#i-basket"/></svg> Browse Marketplace</a>
            <?php endif; ?>
        </div>
        <div class="ff-hero-art" aria-hidden="true">
            <img src="farmfresh-produce-crate.png" alt="">
        </div>
    </section>

<?php if ($userType === "Farmer"): ?>
    <section class="ff-stats" aria-label="Farm statistics">
        <div class="ff-stat ff-glass">
            <span class="ff-stat-icon"><svg class="ic" aria-hidden="true"><use href="#i-sprout"/></svg></span>
            <div><div class="num"><?php echo (int)$productCount; ?></div><div class="label">Products Listed</div></div>
        </div>
        <div class="ff-stat ff-glass">
            <span class="ff-stat-icon"><svg class="ic" aria-hidden="true"><use href="#i-clock"/></svg></span>
            <div><div class="num"><?php echo (int)$pendingCount; ?></div><div class="label">Pending Order Items</div></div>
        </div>
        <div class="ff-stat ff-glass">
            <span class="ff-stat-icon"><svg class="ic" aria-hidden="true"><use href="#i-coins"/></svg></span>
            <div><div class="num"><?php echo money($revenue); ?></div><div class="label">Revenue (Fulfilled)</div></div>
        </div>
    </section>

    <section class="ff-panel ff-glass" aria-labelledby="recentTitle">
        <div class="ff-panel-head">
            <div>
                <h2 id="recentTitle">Recent Order Activity</h2>
                <span class="ff-underline" aria-hidden="true"></span>
            </div>
            <a class="ff-pill-btn" href="farmer_orders.php">View All <svg class="ic ic-sm" aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
        </div>
        <?php if ($recent->num_rows === 0): ?>
            <div class="ff-empty">
                <span class="ff-stat-icon"><svg class="ic" aria-hidden="true"><use href="#i-inbox"/></svg></span>
                No orders yet. Share your marketplace listings to get your first sale!
            </div>
        <?php else: ?>
            <div class="ff-table-wrap">
            <table class="ff-table">
                <tr><th>Product</th><th>Customer</th><th>Qty</th><th>Subtotal</th><th>Status</th><th>Date</th></tr>
                <?php while ($row = $recent->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo h($row["product_name"]); ?></td>
                        <td><?php echo h($row["customer_name"]); ?></td>
                        <td><?php echo (int)$row["quantity"]; ?></td>
                        <td><?php echo money($row["subtotal"]); ?></td>
                        <td><span class="status-pill status-<?php echo h($row["status"]); ?>"><?php echo h($row["status"]); ?></span></td>
                        <td><?php echo date("M j, Y", strtotime($row["created_at"])); ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
            </div>
        <?php endif; ?>
    </section>

<?php else: ?>
    <section class="ff-stats" aria-label="Your statistics">
        <div class="ff-stat ff-glass">
            <span class="ff-stat-icon"><svg class="ic" aria-hidden="true"><use href="#i-receipt"/></svg></span>
            <div><div class="num"><?php echo (int)$orderCount; ?></div><div class="label">Orders Placed</div></div>
        </div>
        <div class="ff-stat ff-glass">
            <span class="ff-stat-icon"><svg class="ic" aria-hidden="true"><use href="#i-cart"/></svg></span>
            <div><div class="num"><?php echo (int)$cartCount; ?></div><div class="label">Items in Cart</div></div>
        </div>
        <div class="ff-stat ff-glass">
            <span class="ff-stat-icon"><svg class="ic" aria-hidden="true"><use href="#i-store"/></svg></span>
            <div><div class="num"><?php echo (int)$productAvailable; ?></div><div class="label">Products Available Now</div></div>
        </div>
    </section>

    <section class="ff-panel ff-glass" aria-labelledby="recentTitle">
        <div class="ff-panel-head">
            <div>
                <h2 id="recentTitle">Recent Orders</h2>
                <span class="ff-underline" aria-hidden="true"></span>
            </div>
            <a class="ff-pill-btn" href="orders.php">View All <svg class="ic ic-sm" aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
        </div>
        <?php if ($recent->num_rows === 0): ?>
            <div class="ff-empty">
                <span class="ff-stat-icon"><svg class="ic" aria-hidden="true"><use href="#i-basket"/></svg></span>
                No orders yet. Visit the marketplace to find fresh produce near you.
            </div>
        <?php else: ?>
            <div class="ff-table-wrap">
            <table class="ff-table">
                <tr><th>Order #</th><th>Total</th><th>Date</th><th></th></tr>
                <?php while ($row = $recent->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo (int)$row["order_id"]; ?></td>
                        <td><?php echo money($row["total_amount"]); ?></td>
                        <td><?php echo date("M j, Y", strtotime($row["created_at"])); ?></td>
                        <td><a class="ff-pill-btn" href="orders.php">Details</a></td>
                    </tr>
                <?php endwhile; ?>
            </table>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>

</main>
</body>
</html>
