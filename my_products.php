<?php
session_start();
require_once "db.php";
require_once "includes/auth.php";
require_login();
require_type("Farmer");

$farmerId = current_user_id();
$stmt = $conn->prepare("SELECT product_id, product_name, category, price, unit, quantity_available, status, image_emoji FROM products WHERE farmer_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $farmerId);
$stmt->execute();
$products = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>My Products - FarmFresh</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include "includes/nav.php"; ?>
<main style="max-width:1000px;margin:0 auto;font-family:Arial,sans-serif;padding:0 12px;">
    <h1>My Products</h1>
    <p><a href="product_form.php">+ Add product</a></p>
    <?php if(isset($_SESSION['flash'])){ $f=$_SESSION['flash']; unset($_SESSION['flash']); echo '<p style="padding:8px;border:1px solid #999;">'.h($f['message']).'</p>'; } ?>
    <table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse;width:100%;">
        <tr><th>Product</th><th>Category</th><th>Price</th><th>Available</th><th>Status</th><th>Actions</th></tr>
        <?php if ($products->num_rows > 0): while ($p = $products->fetch_assoc()): ?>
        <tr>
            <td><?php echo h($p["image_emoji"]." ".$p["product_name"]); ?></td>
            <td><?php echo h($p["category"]); ?></td>
            <td><?php echo money($p["price"]); ?> / <?php echo h($p["unit"]); ?></td>
            <td><?php echo (int)$p["quantity_available"]; ?></td>
            <td><?php echo h($p["status"]); ?></td>
            <td>
                <a href="product_form.php?id=<?php echo (int)$p['product_id']; ?>">Edit</a>
                <form method="post" action="product_delete.php" style="display:inline;" onsubmit="return confirm('Delete this product?');">
                    <input type="hidden" name="product_id" value="<?php echo (int)$p["product_id"]; ?>">
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        <?php endwhile; else: ?>
        <tr><td colspan="6">No products yet.</td></tr>
        <?php endif; ?>
    </table>
</main>
</body>
</html>

