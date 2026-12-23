<?php
session_start();
require_once "db.php";
require_once "includes/auth.php";
require_type("Customer");

$cart = $_SESSION["cart"] ?? [];
$items = [];
$total = 0;

if (!empty($cart)) {
    $ids = array_map("intval", array_keys($cart));
    $placeholders = implode(",", array_fill(0, count($ids), "?"));
    $types = str_repeat("i", count($ids));
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id IN ($placeholders)");
    $stmt->bind_param($types, ...$ids);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($p = $result->fetch_assoc()) {
        $qty = min((int)$cart[$p["product_id"]]["quantity"], (int)$p["quantity_available"]);
        if ($qty <= 0) continue;
        $subtotal = $qty * (float)$p["price"];
        $total += $subtotal;
        $items[] = array_merge($p, ["cart_qty" => $qty, "subtotal" => $subtotal]);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - FarmFresh</title>
    <link rel="stylesheet" href="dashboard.css?v=20261118b">
</head>
<body class="ff-page cart-page">
<?php include "includes/sprite.php"; ?>
<?php $active = "cart"; include "includes/nav_ff.php"; ?>

<main class="ff-shell">
    <section class="ff-pagehead">
        <div>
            <span class="ff-eyebrow"><svg class="ic ic-sm" aria-hidden="true"><use href="#i-cart"/></svg> Customer Cart</span>
            <h1>Your Cart</h1>
            <p>Review your items before placing the order.</p>
        </div>
        <div class="ff-pagehead-actions"><a class="ff-btn-ghost" href="marketplace.php"><svg class="ic ic-sm" aria-hidden="true"><use href="#i-arrow-left"/></svg> Keep Browsing</a></div>
    </section>

    <?php include "includes/flash.php"; ?>

    <?php if (empty($items)): ?>
        <section class="ff-panel ff-glass">
            <div class="ff-empty">
                <span class="ff-stat-icon"><svg class="ic" aria-hidden="true"><use href="#i-cart"/></svg></span>
                Your cart is empty.<br><a class="ff-pill-btn" style="margin-top:14px" href="marketplace.php">Browse the marketplace <svg class="ic ic-sm" aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
            </div>
        </section>
    <?php else: ?>
        <div class="ff-split">
            <section class="ff-panel ff-glass" aria-labelledby="cartTitle">
                <div class="ff-panel-head"><div><h2 id="cartTitle">Items</h2><span class="ff-underline" aria-hidden="true"></span></div></div>
                <?php foreach ($items as $item): ?>
                    <div class="ff-cart-row">
                        <div class="ff-cart-name">
                            <?php echo h($item["image_emoji"]); ?> <?php echo h($item["product_name"]); ?>
                            <small><?php echo money($item["price"]); ?> / <?php echo h($item["unit"]); ?></small>
                        </div>
                        <form class="ff-cart-qty" method="post" action="update_cart.php">
                            <input type="hidden" name="product_id" value="<?php echo (int)$item["product_id"]; ?>">
                            <input class="ff-input qty" type="number" name="quantity" min="1" max="<?php echo (int)$item["quantity_available"]; ?>" value="<?php echo (int)$item["cart_qty"]; ?>" aria-label="Quantity">
                            <button class="ff-pill-btn" type="submit">Update</button>
                        </form>
                        <div class="ff-cart-sub"><?php echo money($item["subtotal"]); ?></div>
                        <a class="ff-icon-btn danger" href="remove_from_cart.php?product_id=<?php echo (int)$item["product_id"]; ?>" aria-label="Remove <?php echo h($item["product_name"]); ?>"><svg class="ic" aria-hidden="true"><use href="#i-trash"/></svg></a>
                    </div>
                <?php endforeach; ?>
                <div class="ff-total"><span>Total</span><strong><?php echo money($total); ?></strong></div>
            </section>

            <section class="ff-panel ff-glass" aria-labelledby="delTitle">
                <div class="ff-panel-head"><div><h2 id="delTitle">Delivery Details</h2><span class="ff-underline" aria-hidden="true"></span></div></div>
                <form class="ff-form" method="post" action="checkout.php">
                    <div class="ff-field">
                        <label for="delivery_address">Delivery Address</label>
                        <textarea class="ff-textarea" id="delivery_address" name="delivery_address" required placeholder="Where should this order be delivered?"></textarea>
                    </div>
                    <div class="ff-field">
                        <label for="notes">Notes (optional)</label>
                        <input class="ff-input" type="text" id="notes" name="notes" placeholder="e.g. preferred delivery time">
                    </div>
                    <button class="main-button" type="submit"><svg class="ic" aria-hidden="true"><use href="#i-check"/></svg> Place Order</button>
                </form>
            </section>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
