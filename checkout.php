<?php
session_start();
require_once "db.php";
require_once "includes/auth.php";
require_type("Customer");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cart.php");
    exit;
}

$deliveryAddress = trim($_POST["delivery_address"] ?? "");
$notes = trim($_POST["notes"] ?? "");
$cart = $_SESSION["cart"] ?? [];

if ($deliveryAddress === "" || empty($cart)) {
    $_SESSION["flash"] = ["type" => "error", "message" => "Please add items and a delivery address before checking out."];
    header("Location: cart.php");
    exit;
}

$ids = array_map("intval", array_keys($cart));
$placeholders = implode(",", array_fill(0, count($ids), "?"));
$types = str_repeat("i", count($ids));
$stmt = $conn->prepare("SELECT * FROM products WHERE product_id IN ($placeholders) FOR UPDATE");

$conn->begin_transaction();

try {
    $stmt->bind_param($types, ...$ids);
    $stmt->execute();
    $result = $stmt->get_result();

    $orderItems = [];
    $total = 0;

    while ($p = $result->fetch_assoc()) {
        $qty = min((int)$cart[$p["product_id"]]["quantity"], (int)$p["quantity_available"]);
        if ($qty <= 0) continue;
        $subtotal = $qty * (float)$p["price"];
        $total += $subtotal;
        $orderItems[] = [
            "product_id" => $p["product_id"],
            "farmer_id" => $p["farmer_id"],
            "product_name" => $p["product_name"],
            "quantity" => $qty,
            "price_each" => $p["price"],
            "subtotal" => $subtotal,
        ];
    }

    if (empty($orderItems)) {
        throw new Exception("No valid items to order.");
    }

    $customerId = current_user_id();
    $orderStmt = $conn->prepare("INSERT INTO orders (customer_id, total_amount, delivery_address, notes) VALUES (?, ?, ?, ?)");
    $orderStmt->bind_param("idss", $customerId, $total, $deliveryAddress, $notes);
    $orderStmt->execute();
    $orderId = $conn->insert_id;

    $itemStmt = $conn->prepare(
        "INSERT INTO order_items (order_id, product_id, farmer_id, product_name, quantity, price_each, subtotal)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $stockStmt = $conn->prepare("UPDATE products SET quantity_available = quantity_available - ? WHERE product_id = ?");

    foreach ($orderItems as $item) {
        $itemStmt->bind_param(
            "iiisidd",
            $orderId,
            $item["product_id"],
            $item["farmer_id"],
            $item["product_name"],
            $item["quantity"],
            $item["price_each"],
            $item["subtotal"]
        );
        $itemStmt->execute();

        $stockStmt->bind_param("ii", $item["quantity"], $item["product_id"]);
        $stockStmt->execute();
    }

    $conn->commit();
    unset($_SESSION["cart"]);
    $_SESSION["flash"] = ["type" => "success", "message" => "Order #$orderId placed successfully!"];
    header("Location: orders.php");
    exit;
} catch (Exception $e) {
    $conn->rollback();
    $_SESSION["flash"] = ["type" => "error", "message" => "Checkout failed. Please try again."];
    header("Location: cart.php");
    exit;
}
