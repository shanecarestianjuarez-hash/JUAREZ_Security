<?php
session_start();
require_once "includes/auth.php";
require_type("Customer");

$productId = (int)($_GET["product_id"] ?? 0);
unset($_SESSION["cart"][$productId]);

header("Location: cart.php");
exit;
