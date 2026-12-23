<?php
session_start();
require_once "db.php";
require_once "includes/auth.php";
require_type("Farmer");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $farmerId = current_user_id();
    $productId = (int)($_POST["product_id"] ?? 0);

    $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ? AND farmer_id = ?");
    $stmt->bind_param("ii", $productId, $farmerId);
    $stmt->execute();

    $_SESSION["flash"] = ["type" => "success", "message" => "Product deleted."];
}

header("Location: my_products.php");
exit;
