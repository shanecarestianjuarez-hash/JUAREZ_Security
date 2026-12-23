<?php
session_start();
require_once "db.php";
require_once "includes/auth.php";
require_type("Farmer");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: my_products.php");
    exit;
}

$farmerId = current_user_id();
$productId = (int)($_POST["product_id"] ?? 0);
$name = trim($_POST["product_name"] ?? "");
$category = trim($_POST["category"] ?? "Other");
$description = trim($_POST["description"] ?? "");
$price = (float)($_POST["price"] ?? 0);
$unit = trim($_POST["unit"] ?? "kg");
$qty = (int)($_POST["quantity_available"] ?? 0);
$emoji = trim($_POST["image_emoji"] ?? "🌾");
$status = in_array($_POST["status"] ?? "active", ["active", "inactive"], true) ? $_POST["status"] : "active";

if ($name === "" || $price <= 0 || $qty < 0) {
    $_SESSION["flash"] = ["type" => "error", "message" => "Please fill in all required fields with valid values."];
    header("Location: product_form.php" . ($productId ? "?id=$productId" : ""));
    exit;
}

if ($productId > 0) {
    // Update only if this farmer owns the product.
    $stmt = $conn->prepare(
        "UPDATE products SET product_name=?, category=?, description=?, price=?, unit=?, quantity_available=?, image_emoji=?, status=?
         WHERE product_id = ? AND farmer_id = ?"
    );
    $stmt->bind_param("sssdsissii", $name, $category, $description, $price, $unit, $qty, $emoji, $status, $productId, $farmerId);
    $stmt->execute();
    $_SESSION["flash"] = ["type" => "success", "message" => "Product updated."];
} else {
    $stmt = $conn->prepare(
        "INSERT INTO products (farmer_id, product_name, category, description, price, unit, quantity_available, image_emoji, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("isssdsiss", $farmerId, $name, $category, $description, $price, $unit, $qty, $emoji, $status);
    $stmt->execute();
    $_SESSION["flash"] = ["type" => "success", "message" => "Product added."];
}

header("Location: my_products.php");
exit;
