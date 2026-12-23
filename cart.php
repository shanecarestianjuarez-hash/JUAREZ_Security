<?php
session_start();
require_once "db.php";
require_once "includes/auth.php";
require_type("Customer");

$cart = $_SESSION["cart"] ?? [];
$items = [];
$total = 0.0;
if (!empty($cart)) {
    $ids = array_map('intval', array_keys($cart));
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $types = str_repeat('i', count($ids));
    $sql = "SELECT p.product_id, p.product_name, p.price, p.unit, p.quantity_available, p.image_emoji, u.full_name AS farmer_name
            FROM products p JOIN users u ON u.user_id = p.farmer_id WHERE p.product_id IN ($placeholders)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$ids);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $pid = $row["product_id"];
        $qty = min((int)$cart[$pid]["quantity"], (int)$row["quantity_available"]);
        if ($qty < 1) continue;
        $row["cart_qty"] = $qty;
        $row["subtotal"] = $qty * (float)$row["price"];
        $total += $row["subtotal"];
        $items[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Cart - FarmFresh</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include "includes/nav.php"; ?>
<main style="max-width:1000px;margin:0 auto;font-family:Arial,sans-serif;padding:0 12px;">
    <h1>Cart</h1>
    <?php if(isset($_SESSION['flash'])){ $f=$_SESSION['flash']; unset($_SESSION['flash']); echo '<p style="padding:8px;border:1px solid #999;">'.h($f['message']).'</p>'; } ?>
    <?php if (empty($items)): ?>
        <p>Your cart is empty. <a href="marketplace.php">Browse marketplace</a></p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse;width:100%;">
            <tr><th>Product</th><th>Farmer</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?php echo h($item["image_emoji"]." ".$item["product_name"]); ?></td>
                <td><?php echo h($item["farmer_name"]); ?></td>
                <td><?php echo money($item["price"]); ?> / <?php echo h($item["unit"]); ?></td>
                <td>
                    <form method="post" action="update_cart.php" style="display:inline;">
                        <input type="hidden" name="product_id" value="<?php echo (int)$item["product_id"]; ?>">
                        <input type="number" name="quantity" min="1" max="<?php echo (int)$item["quantity_available"]; ?>" value="<?php echo (int)$item["cart_qty"]; ?>" style="width:60px;">
                        <button type="submit">Update</button>
                    </form>
                </td>
                <td><?php echo money($item["subtotal"]); ?></td>
                <td><a href="remove_from_cart.php?product_id=<?php echo (int)$item["product_id"]; ?>">Remove</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p><strong>Total: <?php echo money($total); ?></strong></p>
        <h2>Checkout</h2>
        <form method="post" action="checkout.php">
            <p><label>Delivery address<br><textarea name="delivery_address" required rows="3" cols="40"></textarea></label></p>
            <p><label>Notes (optional)<br><input type="text" name="notes" style="width:300px;"></label></p>
            <button type="submit">Place order</button>
        </form>
    <?php endif; ?>
</main>
</body>
</html>
