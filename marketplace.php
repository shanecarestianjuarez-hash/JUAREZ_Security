<?php
session_start();
require_once "db.php";
require_once "includes/auth.php";
require_type("Customer");

$search = trim($_GET["q"] ?? "");
$category = trim($_GET["category"] ?? "");

$sql = "SELECT p.*, u.full_name AS farmer_name FROM products p
        JOIN users u ON u.user_id = p.farmer_id
        WHERE p.status = 'active' AND p.quantity_available > 0";
$params = [];
$types = "";

if ($search !== "") {
    $sql .= " AND p.product_name LIKE ?";
    $params[] = "%" . $search . "%";
    $types .= "s";
}
if ($category !== "") {
    $sql .= " AND p.category = ?";
    $params[] = $category;
    $types .= "s";
}
$sql .= " ORDER BY p.created_at DESC";

$stmt = $conn->prepare($sql);
if ($params) { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$products = $stmt->get_result();

$categories = $conn->query("SELECT DISTINCT category FROM products WHERE status = 'active' ORDER BY category");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketplace - FarmFresh</title>
    <link rel="stylesheet" href="dashboard.css?v=20261118b">
</head>
<body class="ff-page marketplace-page">
<?php include "includes/sprite.php"; ?>
<?php $active = "marketplace"; include "includes/nav_ff.php"; ?>

<main class="ff-shell">
    <section class="ff-pagehead">
        <div>
            <span class="ff-eyebrow"><svg class="ic ic-sm" aria-hidden="true"><use href="#i-store"/></svg> Customer Marketplace</span>
            <h1>Marketplace</h1>
            <p>Fresh products listed directly by local farmers.</p>
        </div>
        
    </section>

    <?php include "includes/flash.php"; ?>

    <form method="get" class="ff-search ff-glass" role="search">
        <div class="ff-input-ic">
            <svg class="ic" aria-hidden="true"><use href="#i-search"/></svg>
            <input class="ff-input" type="text" name="q" placeholder="Search products..." value="<?php echo h($search); ?>" aria-label="Search products">
        </div>
        <select class="ff-select" name="category" aria-label="Category">
            <option value="">All Categories</option>
            <?php while ($c = $categories->fetch_assoc()): ?>
                <option value="<?php echo h($c["category"]); ?>" <?php echo $category === $c["category"] ? "selected" : ""; ?>>
                    <?php echo h($c["category"]); ?>
                </option>
            <?php endwhile; ?>
        </select>
        <button class="main-button sm" type="submit"><svg class="ic ic-sm" aria-hidden="true"><use href="#i-search"/></svg> Filter</button>
    </form>

    <?php if ($products->num_rows === 0): ?>
        <section class="ff-panel ff-glass">
            <div class="ff-empty">
                <span class="ff-stat-icon"><svg class="ic" aria-hidden="true"><use href="#i-leaf"/></svg></span>
                No products match right now. Try a different search.
            </div>
        </section>
    <?php else: ?>
        <section class="ff-grid" aria-label="Products">
            <?php while ($p = $products->fetch_assoc()): ?>
                <article class="ff-product ff-glass">
                    <div class="ff-product-top">
                        <div class="ff-emoji" aria-hidden="true"><?php echo h($p["image_emoji"]); ?></div>
                        <span class="ff-chip"><?php echo h($p["category"]); ?></span>
                    </div>
                    <h3><?php echo h($p["product_name"]); ?></h3>
                    <p class="desc"><?php echo h($p["description"]); ?></p>
                    <div class="ff-price"><?php echo money($p["price"]); ?> <small>/ <?php echo h($p["unit"]); ?></small></div>
                    <div class="ff-meta">By <?php echo h($p["farmer_name"]); ?> &middot; <?php echo (int)$p["quantity_available"]; ?> <?php echo h($p["unit"]); ?> available</div>
                    <form class="ff-buy" method="post" action="add_to_cart.php">
                        <input type="hidden" name="product_id" value="<?php echo (int)$p["product_id"]; ?>">
                        <input class="ff-input qty" type="number" name="quantity" min="1" max="<?php echo (int)$p["quantity_available"]; ?>" value="1" aria-label="Quantity">
                        <button class="main-button sm" type="submit"><svg class="ic ic-sm" aria-hidden="true"><use href="#i-cart"/></svg> Add</button>
                    </form>
                </article>
            <?php endwhile; ?>
        </section>
    <?php endif; ?>
</main>
</body>
</html>
