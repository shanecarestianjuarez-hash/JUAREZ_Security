<?php
session_start();
require_once "db.php";
require_once "includes/auth.php";
require_login();

$q = trim($_GET["q"] ?? "");
$category = trim($_GET["category"] ?? "");
$categories = $conn->query("SELECT DISTINCT category FROM products WHERE status = 'active' ORDER BY category");

$sql = "SELECT p.product_id, p.product_name, p.category, p.description, p.price, p.unit, p.quantity_available, p.image_emoji, u.full_name AS farmer_name
        FROM products p JOIN users u ON u.user_id = p.farmer_id
        WHERE p.status = 'active' AND p.quantity_available > 0";
$params = []; $types = "";
if ($q !== "") { $sql .= " AND (p.product_name LIKE ? OR p.description LIKE ?)"; $like = "%$q%"; $params[]=$like; $params[]=$like; $types.="ss"; }
if ($category !== "") { $sql .= " AND p.category = ?"; $params[]=$category; $types.="s"; }
$sql .= " ORDER BY p.created_at DESC";
$stmt = $conn->prepare($sql);
if ($types !== "") { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$products = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Marketplace - FarmFresh</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include "includes/nav.php"; ?>
<main style="max-width:1000px;margin:0 auto;font-family:Arial,sans-serif;padding:0 12px;">
    <h1>Marketplace</h1>
    <?php if(isset($_SESSION['flash'])){ $f=$_SESSION['flash']; unset($_SESSION['flash']); echo '<p style="padding:8px;border:1px solid #999;">'.h($f['message']).'</p>'; } ?>
    <form method="get" action="marketplace.php" style="margin-bottom:12px;">
        <input type="text" name="q" placeholder="Search products" value="<?php echo h($q); ?>">
        <select name="category">
            <option value="">All categories</option>
            <?php if ($categories) { $categories->data_seek(0); while ($cat = $categories->fetch_assoc()): $c=$cat["category"]; ?>
                <option value="<?php echo h($c); ?>" <?php echo $category===$c?'selected':''; ?>><?php echo h($c); ?></option>
            <?php endwhile; } ?>
        </select>
        <button type="submit">Filter</button>
    </form>

    <?php if ($products->num_rows === 0): ?>
        <p>No products found.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse;width:100%;">
            <tr><th>Product</th><th>Category</th><th>Farmer</th><th>Price</th><th>Available</th><th>Action</th></tr>
            <?php while ($p = $products->fetch_assoc()): ?>
            <tr>
                <td><?php echo h($p["image_emoji"]." ".$p["product_name"]); ?><br><small><?php echo h($p["description"]); ?></small></td>
                <td><?php echo h($p["category"]); ?></td>
                <td><?php echo h($p["farmer_name"]); ?></td>
                <td><?php echo money($p["price"]); ?> / <?php echo h($p["unit"]); ?></td>
                <td><?php echo (int)$p["quantity_available"]; ?></td>
                <td>
                    <?php if (current_user_type() === "Customer"): ?>
                    <form method="post" action="add_to_cart.php" style="display:inline;">
                        <input type="hidden" name="product_id" value="<?php echo (int)$p["product_id"]; ?>">
                        <input type="number" name="quantity" min="1" max="<?php echo (int)$p["quantity_available"]; ?>" value="1" style="width:60px;">
                        <button type="submit">Add to cart</button>
                    </form>
                    <?php else: ?>-
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php endif; ?>
</main>
</body>
</html>

