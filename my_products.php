<?php
session_start();
require_once "db.php";
require_once "includes/auth.php";
require_type("Farmer");

$farmerId = current_user_id();
$products = $conn->query("SELECT * FROM products WHERE farmer_id = " . (int)$farmerId . " ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Products - FarmFresh</title>
    <link rel="stylesheet" href="dashboard.css?v=20261118b">
</head>
<body class="ff-page farmer-products-page">
<?php include "includes/sprite.php"; ?>
<?php $active = "my_products"; include "includes/nav_ff.php"; ?>

<main class="ff-shell">
    <section class="ff-pagehead">
        <div>
            <span class="ff-eyebrow"><svg class="ic ic-sm" aria-hidden="true"><use href="#i-sprout"/></svg> Farmer Products</span>
            <h1>My Products</h1>
            <p>Manage what buyers see in the marketplace.</p>
        </div>
        <div class="ff-pagehead-actions"><a class="main-button" href="product_form.php"><svg class="ic" aria-hidden="true"><use href="#i-plus"/></svg> Add Product</a></div>
    </section>

    <?php include "includes/flash.php"; ?>

    <section class="ff-panel ff-glass ff-table-card">
    <?php if ($products->num_rows === 0): ?>
        <div class="ff-empty">
            <span class="ff-stat-icon"><svg class="ic" aria-hidden="true"><use href="#i-sprout"/></svg></span>
            You haven't listed any products yet.<br><a class="ff-pill-btn" style="margin-top:14px" href="product_form.php">Add your first product</a>
        </div>
    <?php else: ?>
        <div class="ff-table-wrap">
        <table class="ff-table">
            <tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th></th></tr>
            <?php while ($p = $products->fetch_assoc()): ?>
                <tr>
                    <td><span class="ff-emoji-sm"><?php echo h($p["image_emoji"]); ?></span> <?php echo h($p["product_name"]); ?></td>
                    <td><span class="ff-chip"><?php echo h($p["category"]); ?></span></td>
                    <td><?php echo money($p["price"]); ?> / <?php echo h($p["unit"]); ?></td>
                    <td><?php echo (int)$p["quantity_available"]; ?></td>
                    <td><span class="status-pill <?php echo $p["status"] === "active" ? "status-fulfilled" : "status-cancelled"; ?>"><?php echo h($p["status"]); ?></span></td>
                    <td>
                        <div class="ff-actions">
                            <a class="ff-icon-btn" href="product_form.php?id=<?php echo (int)$p["product_id"]; ?>" aria-label="Edit <?php echo h($p["product_name"]); ?>"><svg class="ic" aria-hidden="true"><use href="#i-pen"/></svg></a>
                            <form method="post" action="product_delete.php" onsubmit="return confirm('Delete this product?');">
                                <input type="hidden" name="product_id" value="<?php echo (int)$p["product_id"]; ?>">
                                <button class="ff-icon-btn danger" type="submit" aria-label="Delete <?php echo h($p["product_name"]); ?>"><svg class="ic" aria-hidden="true"><use href="#i-trash"/></svg></button>
                            </form>
                        </div>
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
