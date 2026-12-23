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
    $recent = $conn->query("SELECT oi.order_item_id, oi.product_name, oi.quantity, oi.subtotal, oi.status, o.created_at, u.full_name AS customer_name
         FROM order_items oi JOIN orders o ON o.order_id = oi.order_id JOIN users u ON u.user_id = o.customer_id
         WHERE oi.farmer_id = " . (int)$userId . " ORDER BY o.created_at DESC LIMIT 5");
} else {
    $orderCount = $conn->query("SELECT COUNT(*) c FROM orders WHERE customer_id = " . (int)$userId)->fetch_assoc()["c"];
    $cartCount = 0;
    if (isset($_SESSION["cart"]) && is_array($_SESSION["cart"])) { foreach ($_SESSION["cart"] as $item) { $cartCount += (int)($item["quantity"] ?? 0); } }
    $productAvailable = $conn->query("SELECT COUNT(*) c FROM products WHERE status = 'active' AND quantity_available > 0")->fetch_assoc()["c"];
    $recent = $conn->query("SELECT o.order_id, o.total_amount, o.created_at FROM orders o WHERE o.customer_id = " . (int)$userId . " ORDER BY o.created_at DESC LIMIT 5");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FarmFresh</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include "includes/nav.php"; ?>
<main style="max-width:1000px;margin:0 auto;font-family:Arial,sans-serif;padding:0 12px;">
    <h1>Dashboard</h1>
    <p>Welcome, <?php echo h(current_user_name()); ?> (<?php echo h($userType); ?>)</p>
    <?php if(isset($_SESSION['flash'])){ $f=$_SESSION['flash']; unset($_SESSION['flash']); echo '<p style="padding:8px;border:1px solid #999;">'.h($f['message']).'</p>'; } ?>

    <?php if ($userType === "Farmer"): ?>
        <p><strong>Products:</strong> <?php echo (int)$productCount; ?> &nbsp; | &nbsp;
           <strong>Pending order items:</strong> <?php echo (int)$pendingCount; ?> &nbsp; | &nbsp;
           <strong>Revenue (fulfilled):</strong> <?php echo money($revenue); ?></p>
        <p><a href="product_form.php">+ Add product</a> | <a href="farmer_orders.php">View orders</a></p>
        <h2>Recent order items</h2>
        <table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse;width:100%;">
            <tr><th>When</th><th>Product</th><th>Customer</th><th>Qty</th><th>Subtotal</th><th>Status</th></tr>
            <?php if ($recent && $recent->num_rows > 0): while ($row = $recent->fetch_assoc()): ?>
            <tr>
                <td><?php echo h($row["created_at"]); ?></td>
                <td><?php echo h($row["product_name"]); ?></td>
                <td><?php echo h($row["customer_name"]); ?></td>
                <td><?php echo (int)$row["quantity"]; ?></td>
                <td><?php echo money($row["subtotal"]); ?></td>
                <td><?php echo h($row["status"]); ?></td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="6">No order items yet.</td></tr>
            <?php endif; ?>
        </table>
    <?php else: ?>
        <p><strong>Orders placed:</strong> <?php echo (int)$orderCount; ?> &nbsp; | &nbsp;
           <strong>Items in cart:</strong> <?php echo (int)$cartCount; ?> &nbsp; | &nbsp;
           <strong>Products available:</strong> <?php echo (int)$productAvailable; ?></p>
        <p><a href="marketplace.php">Browse marketplace</a> | <a href="cart.php">View cart</a></p>
        <h2>Recent orders</h2>
        <table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse;width:100%;">
            <tr><th>Order #</th><th>Date</th><th>Total</th><th></th></tr>
            <?php if ($recent && $recent->num_rows > 0): while ($row = $recent->fetch_assoc()): ?>
            <tr>
                <td>#<?php echo (int)$row["order_id"]; ?></td>
                <td><?php echo h($row["created_at"]); ?></td>
                <td><?php echo money($row["total_amount"]); ?></td>
                <td><a href="orders.php">View</a></td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="4">No orders yet. <a href="marketplace.php">Start shopping</a></td></tr>
            <?php endif; ?>
        </table>
    <?php endif; ?>
</main>
</body>
</html>
