<?php
session_start();
require_once "db.php";
require_once "includes/auth.php";
require_type("Farmer");

$farmerId = current_user_id();
$items = $conn->prepare(
    "SELECT oi.order_item_id, oi.product_name, oi.quantity, oi.price_each, oi.subtotal, oi.status, o.order_id, o.created_at, o.delivery_address, u.full_name AS customer_name
     FROM order_items oi JOIN orders o ON o.order_id = oi.order_id JOIN users u ON u.user_id = o.customer_id
     WHERE oi.farmer_id = ? ORDER BY o.created_at DESC, oi.order_item_id DESC");
$items->bind_param("i", $farmerId);
$items->execute();
$res = $items->get_result();
$statuses = ['pending','confirmed','fulfilled','cancelled'];
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Farmer Orders - FarmFresh</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include "includes/nav.php"; ?>
<main style="max-width:1000px;margin:0 auto;font-family:Arial,sans-serif;padding:0 12px;">
    <h1>Orders for My Products</h1>
    <?php if(isset($_SESSION['flash'])){ $f=$_SESSION['flash']; unset($_SESSION['flash']); echo '<p style="padding:8px;border:1px solid #999;">'.h($f['message']).'</p>'; } ?>
    <table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse;width:100%;">
        <tr><th>When</th><th>Order</th><th>Product</th><th>Customer</th><th>Qty</th><th>Subtotal</th><th>Status</th><th>Update</th></tr>
        <?php if ($res->num_rows > 0): while ($r = $res->fetch_assoc()): ?>
        <tr>
            <td><?php echo h($r["created_at"]); ?></td>
            <td>#<?php echo (int)$r["order_id"]; ?></td>
            <td><?php echo h($r["product_name"]); ?><br><small>Deliver to: <?php echo h($r["delivery_address"]); ?></small></td>
            <td><?php echo h($r["customer_name"]); ?></td>
            <td><?php echo (int)$r["quantity"]; ?></td>
            <td><?php echo money($r["subtotal"]); ?></td>
            <td><?php echo h($r["status"]); ?></td>
            <td>
                <form method="post" action="order_item_update.php" style="display:inline;">
                    <input type="hidden" name="order_item_id" value="<?php echo (int)$r["order_item_id"]; ?>">
                    <select name="status">
                        <?php foreach ($statuses as $s): ?>
                            <option value="<?php echo $s; ?>" <?php echo $r["status"]===$s?'selected':''; ?>><?php echo $s; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit">Save</button>
                </form>
            </td>
        </tr>
        <?php endwhile; else: ?>
        <tr><td colspan="8">No order items yet.</td></tr>
        <?php endif; ?>
    </table>
</main>
</body>
</html>

