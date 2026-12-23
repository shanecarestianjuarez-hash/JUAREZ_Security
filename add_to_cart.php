<?php
session_start();
require_once "db.php";
require_once "includes/auth.php";
require_type("Customer");

$productId = (int)($_POST["product_id"] ?? 0);
$quantity = max(1, (int)($_POST["quantity"] ?? 1));

$stmt = $conn->prepare("SELECT product_id, quantity_available FROM products WHERE product_id = ? AND status = 'active'");
$stmt->bind_param("i", $productId);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    $_SESSION["flash"] = ["type" => "error", "message" => "That product is no longer available."];
    header("Location: marketplace.php");
    exit;
}

$quantity = min($quantity, (int)$product["quantity_available"]);

if (!isset($_SESSION["cart"]) || !is_array($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

if (isset($_SESSION["cart"][$productId])) {
    $newQty = $_SESSION["cart"][$productId]["quantity"] + $quantity;
    $_SESSION["cart"][$productId]["quantity"] = min($newQty, (int)$product["quantity_available"]);
} else {
    $_SESSION["cart"][$productId] = ["quantity" => $quantity];
}

$_SESSION["flash"] = ["type" => "success", "message" => "Added to cart."];
header("Location: marketplace.php");
exit;
