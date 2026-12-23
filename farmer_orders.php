<?php
session_start();
require_once "db.php";
require_once "includes/auth.php";
require_type("Farmer");

$farmerId = current_user_id();
$stmt = $conn->prepare(
    "SELECT oi.*, o.created_at, o.delivery_address, u.full_name AS customer_name, u.phone AS customer_phone
     FROM order_items oi
     JOIN orders o ON o.order_id = oi.order_id
     JOIN users u ON u.user_id = o.customer_id
     WHERE oi.farmer_id = ?
     ORDER BY o.created_at DESC"
);
$stmt->bind_param("i", $farmerId);
$stmt->execute();
$items = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders Received - FarmFresh</title>
    <link rel="stylesheet" href="dashboard.css?v=20261118b">
</head>
<body class="ff-page farmer-orders-page">
<?php include "includes/sprite.php"; ?>
<?php $active = "farmer_orders"; include "includes/nav_ff.php"; ?>

<main class="ff-shell">
    <section class="ff-pagehead">
        <div>
            <span class="ff-eyebrow"><svg class="ic ic-sm" aria-hidden="true"><use href="#i-inbox"/></svg> Farmer Orders</span>
            <h1>Orders Received</h1>
            <p>Items customers have ordered from your listings.</p>
        </div>
        
    </section>

    <?php include "includes/flash.php"; ?>

    <section class="ff-panel ff-glass ff-table-card">
    <?php if ($items->num_rows === 0): ?>
        <div class="ff-empty">
            <span class="ff-stat-icon"><svg class="ic" aria-hidden="true"><use href="#i-truck"/></svg></span>
            No orders yet for your products.
        </div>
    <?php else: ?>
        <div class="ff-table-wrap">
        <table class="ff-table">
            <tr><th>Product</th><th>Qty</th><th>Subtotal</th><th>Customer</th><th>Delivery</th><th>Date</th><th>Status</th><th></th></tr>
            <?php while ($item = $items->fetch_assoc()): ?>
                <tr>
                    <td><?php echo h($item["product_name"]); ?></td>
                    <td><?php echo (int)$item["quantity"]; ?></td>
                    <td><?php echo money($item["subtotal"]); ?></td>
                    <td><?php echo h($item["customer_name"]); ?><small><?php echo h($item["customer_phone"]); ?></small></td>
                    <td class="wrap"><?php echo h($item["delivery_address"]); ?></td>
                    <td><?php echo date("M j, Y", strtotime($item["created_at"])); ?></td>
                    <td><span class="status-pill status-<?php echo h($item["status"]); ?>"><?php echo h($item["status"]); ?></span></td>
                    <td>
                        <?php if (!in_array($item["status"], ["fulfilled", "cancelled"], true)): ?>
                        <form class="ff-actions" method="post" action="order_item_update.php">
                            <input type="hidden" name="order_item_id" value="<?php echo (int)$item["order_item_id"]; ?>">
                            <select class="ff-select sm" name="status" aria-label="New status">
                                <option value="pending" <?php echo $item["status"] === "pending" ? "selected" : ""; ?>>Pending</option>
                                <option value="confirmed" <?php echo $item["status"] === "confirmed" ? "selected" : ""; ?>>Confirmed</option>
                                <option value="fulfilled">Fulfilled</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                            <button class="ff-pill-btn" type="submit">Update</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
        </div>
    <?php endif; ?>
    </section>
</main>
</body>
</html>
