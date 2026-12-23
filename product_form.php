<?php
session_start();
require_once "db.php";
require_once "includes/auth.php";
require_type("Farmer");

$farmerId = current_user_id();
$editing = isset($_GET["id"]);
$product = [
    "product_id" => "",
    "product_name" => "",
    "category" => "Vegetables",
    "description" => "",
    "price" => "",
    "unit" => "kg",
    "quantity_available" => "",
    "image_emoji" => "🌾",
    "status" => "active",
];

if ($editing) {
    $id = (int)$_GET["id"];
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ? AND farmer_id = ?");
    $stmt->bind_param("ii", $id, $farmerId);
    $stmt->execute();
    $found = $stmt->get_result()->fetch_assoc();
    if (!$found) {
        header("Location: my_products.php");
        exit;
    }
    $product = $found;
}

$categories = ["Vegetables", "Fruits", "Grains", "Dairy & Eggs", "Herbs & Spices", "Other"];
$units = ["kg", "g", "piece", "dozen", "liter", "pack", "bundle"];
$emojis = ["🌾","🍅","🥬","🥕","🍎","🍌","🥚","🥛","🌽","🧄","🧅","🥔","🍇","🍓","🥦","🌶️"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $editing ? "Edit" : "Add"; ?> Product - FarmFresh</title>
    <link rel="stylesheet" href="dashboard.css?v=20261118b">
</head>
<body class="ff-page farmer-form-page">
<?php include "includes/sprite.php"; ?>
<?php $active = "my_products"; include "includes/nav_ff.php"; ?>

<main class="ff-shell">
    <section class="ff-pagehead">
        <div>
            <span class="ff-eyebrow"><svg class="ic ic-sm" aria-hidden="true"><use href="#i-sprout"/></svg> Farmer Products</span>
            <h1><?php echo $editing ? "Edit Product" : "Add Product"; ?></h1>
            <p>Fields marked * are required.</p>
        </div>
        <div class="ff-pagehead-actions"><a class="ff-btn-ghost" href="my_products.php"><svg class="ic ic-sm" aria-hidden="true"><use href="#i-arrow-left"/></svg> Back</a></div>
    </section>

    <?php include "includes/flash.php"; ?>

    <section class="ff-formcard ff-glass">
        <form class="ff-form" method="post" action="product_save.php">
            <input type="hidden" name="product_id" value="<?php echo h($product["product_id"]); ?>">

            <div class="ff-field">
                <label for="product_name">Product Name *</label>
                <input class="ff-input" type="text" id="product_name" name="product_name" required value="<?php echo h($product["product_name"]); ?>">
            </div>

            <div class="ff-row2">
                <div class="ff-field">
                    <label for="category">Category *</label>
                    <select class="ff-select" id="category" name="category" required>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?php echo h($c); ?>" <?php echo $product["category"] === $c ? "selected" : ""; ?>><?php echo h($c); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="ff-field">
                    <label for="image_emoji">Icon</label>
                    <select class="ff-select" id="image_emoji" name="image_emoji">
                        <?php foreach ($emojis as $e): ?>
                            <option value="<?php echo h($e); ?>" <?php echo $product["image_emoji"] === $e ? "selected" : ""; ?>><?php echo h($e); ?> </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="ff-field">
                <label for="description">Description</label>
                <textarea class="ff-textarea" id="description" name="description" placeholder="Tell buyers what makes this product great."><?php echo h($product["description"]); ?></textarea>
            </div>

            <div class="ff-row2">
                <div class="ff-field">
                    <label for="price">Price (₱) *</label>
                    <input class="ff-input" type="number" id="price" name="price" step="0.01" min="0" required value="<?php echo h($product["price"]); ?>">
                </div>
                <div class="ff-field">
                    <label for="unit">Unit *</label>
                    <select class="ff-select" id="unit" name="unit" required>
                        <?php foreach ($units as $u): ?>
                            <option value="<?php echo h($u); ?>" <?php echo $product["unit"] === $u ? "selected" : ""; ?>><?php echo h($u); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="ff-row2">
                <div class="ff-field">
                    <label for="quantity_available">Quantity Available *</label>
                    <input class="ff-input" type="number" id="quantity_available" name="quantity_available" min="0" required value="<?php echo h($product["quantity_available"]); ?>">
                </div>
                <div class="ff-field">
                    <label for="status">Status</label>
                    <select class="ff-select" id="status" name="status">
                        <option value="active" <?php echo $product["status"] === "active" ? "selected" : ""; ?>>Active (visible in marketplace)</option>
                        <option value="inactive" <?php echo $product["status"] === "inactive" ? "selected" : ""; ?>>Inactive (hidden)</option>
                    </select>
                </div>
            </div>

            <button class="main-button" type="submit"><svg class="ic" aria-hidden="true"><use href="#i-save"/></svg> <?php echo $editing ? "Save Changes" : "Add Product"; ?></button>
        </form>
    </section>
</main>
</body>
</html>
