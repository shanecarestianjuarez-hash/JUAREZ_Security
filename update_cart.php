<?php
session_start();
require_once "db.php";
require_once "includes/auth.php";
require_type("Customer");

$productId = (int)($_POST["product_id"] ?? 0);
$quantity = (int)($_POST["quantity"] ?? 0);

if (isset($_SESSION["cart"][$productId])) {
    if ($quantity <= 0) {
        unset($_SESSION["cart"][$productId]);
    } else {
        $stmt = $conn->prepare("SELECT quantity_available FROM products WHERE product_id = ?");
        $stmt->bind_param("i", $productId);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();
        $max = $product ? (int)$product["quantity_available"] : $quantity;
        $_SESSION["cart"][$productId]["quantity"] = min($quantity, max(1, $max));
    }
}

header("Location: cart.php");
exit;
