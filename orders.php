<?php
session_start();
require_once "db.php";
require_once "includes/auth.php";
require_type("Customer");

$customerId = current_user_id();
$orders = $conn->prepare("SELECT order_id, total_amount, delivery_address, notes, created_at FROM orders WHERE customer_id = ? ORDER BY created_at DESC");
$orders->bind_param("i", $customerId);
$orders->execute();
$ordersRes = $orders->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>My Orders - FarmFresh</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include "includes/nav.php"; ?>
<main style="max-width:1000px;margin:0 auto;font-family:Arial,sans-serif;padding:0 12px;">
    <h1>My Orders</h1>
    <?php if(isset($_SESSION['flash'])){ $f=$_SESSION['flash']; unset($_SESSION['flash']); echo '<p style="padding:8px;border:1px solid #999;">'.h($f['message']).'</p>'; } ?>
    <?php if ($ordersRes->num_rows === 0): ?>
        <p>No orders yet.</p>
    <?php else: while ($o = $ordersRes->fetch_assoc()): ?>
        <div style="border:1px solid #ccc;padding:10px;margin:12px 0;background:#fff;">
            <strong>Order #<?php echo (int)$o["order_id"]; ?></strong>
            &nbsp; | &nbsp; <?php echo h($o["created_at"]); ?>
            &nbsp; | &nbsp; Total: <?php echo money($o["total_amount"]); ?>
            <br><small>Deliver to: <?php echo h($o["delivery_address"]); ?><?php if($o["notes"]): ?> | Notes: <?php echo h($o["notes"]); ?><?php endif; ?></small>
            <table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse;width:100%;margin-top:8px;">
                <tr><th>Product</th><th>Farmer</th><th>Qty</th><th>Price</th><th>Subtotal</th><th>Status</th></tr>
                <?php
                $items = $conn->prepare("SELECT oi.product_name, oi.quantity, oi.price_each, oi.subtotal, oi.status, u.full_name AS farmer_name
                    FROM order_items oi JOIN users u ON u.user_id = oi.farmer_id WHERE oi.order_id = ? ORDER BY oi.order_item_id");
                $items->bind_param("i", $o["order_id"]);
                $items->execute();
                $ir = $items->get_result();
                while ($it = $ir->fetch_assoc()): ?>
                <tr>
                    <td><?php echo h($it["product_name"]); ?></td>
                    <td><?php echo h($it["farmer_name"]); ?></td>
                    <td><?php echo (int)$it["quantity"]; ?></td>
                    <td><?php echo money($it["price_each"]); ?></td>
                    <td><?php echo money($it["subtotal"]); ?></td>
                    <td><?php echo h($it["status"]); ?></td>
                </tr>
                <?php endwhile; $items->close(); ?>
            </table>
        </div>
    <?php endwhile; endif; ?>
</main>
</body>
</html>

