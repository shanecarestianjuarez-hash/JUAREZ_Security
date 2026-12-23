<?php
session_start();
require_once "db.php";
require_once "includes/auth.php";
require_type("Farmer");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $farmerId = current_user_id();
    $itemId = (int)($_POST["order_item_id"] ?? 0);
    $status = $_POST["status"] ?? "";
    $allowed = ["pending", "confirmed", "fulfilled", "cancelled"];

    if (in_array($status, $allowed, true)) {
        $stmt = $conn->prepare("UPDATE order_items SET status = ? WHERE order_item_id = ? AND farmer_id = ?");
        $stmt->bind_param("sii", $status, $itemId, $farmerId);
        $stmt->execute();
        $_SESSION["flash"] = ["type" => "success", "message" => "Order status updated."];
    }
}

header("Location: farmer_orders.php");
exit;
