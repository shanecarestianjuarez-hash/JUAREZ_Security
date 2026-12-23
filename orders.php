<?php
session_start();
require_once "db.php";
require_once "includes/auth.php";
require_type("Customer");

$customerId = current_user_id();
$orders = $conn->query(
    "SELECT * FROM orders WHERE customer_id = " . (int)$customerId . " ORDER BY created_at DESC"
);

$itemStmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - FarmFresh</title>
    <link rel="stylesheet" href="dashboard.css?v=20261118b">
</head>
<body class="ff-page orders-page">
<?php include "includes/sprite.php"; ?>
<?php $active = "orders"; include "includes/nav_ff.php"; ?>

<main class="ff-shell">
    <section class="ff-pagehead">
        <div>
            <span class="ff-eyebrow"><svg class="ic ic-sm" aria-hidden="true"><use href="#i-receipt"/></svg> Customer Orders</span>
            <h1>My Orders</h1>
            <p>Track every order you've placed, item by item.</p>
        </div>
        <div class="ff-pagehead-actions"><a class="ff-btn-ghost" href="marketplace.php"><svg class="ic ic-sm" aria-hidden="true"><use href="#i-basket"/></svg> Order More</a></div>
    </section>

    <?php include "includes/flash.php"; ?>

    <?php if ($orders->num_rows === 0): ?>
        <section class="ff-panel ff-glass">
            <div class="ff-empty">
                <span class="ff-stat-icon"><svg class="ic" aria-hidden="true"><use href="#i-receipt"/></svg></span>
                You haven't placed any orders yet.
            </div>
        </section>
    <?php else: ?>
        <?php while ($order = $orders->fetch_assoc()): ?>
            <section class="ff-order ff-glass">
                <div class="ff-order-head">
                    <h3>Order #<?php echo (int)$order["order_id"]; ?><small><?php echo date("M j, Y g:i A", strtotime($order["created_at"])); ?></small></h3>
                    <div class="ff-order-total"><?php echo money($order["total_amount"]); ?></div>
                </div>
                <div class="ff-order-addr">
                    <svg class="ic" aria-hidden="true"><use href="#i-pin"/></svg>
                    <span><?php echo h($order["delivery_address"]); ?><?php if ($order["notes"]): ?> &middot; <?php echo h($order["notes"]); ?><?php endif; ?></span>
                </div>
                <div class="ff-table-wrap">
                <table class="ff-table">
                    <tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th><th>Status</th></tr>
                    <?php
                    $itemStmt->bind_param("i", $order["order_id"]);
                    $itemStmt->execute();
                    $items = $itemStmt->get_result();
                    while ($item = $items->fetch_assoc()):
                    ?>
                        <tr>
                            <td><?php echo h($item["product_name"]); ?></td>
                            <td><?php echo (int)$item["quantity"]; ?></td>
                            <td><?php echo money($item["price_each"]); ?></td>
                            <td><?php echo money($item["subtotal"]); ?></td>
                            <td><span class="status-pill status-<?php echo h($item["status"]); ?>"><?php echo h($item["status"]); ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
                </div>
            </section>
        <?php endwhile; ?>
    <?php endif; ?>
</main>
</body>
</html>
