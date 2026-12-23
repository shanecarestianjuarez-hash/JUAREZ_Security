<?php
// Shared session + access-control helpers.
function require_login() {
    if (!isset($_SESSION["user_id"])) {
        header("Location: index.php");
        exit;
    }
}

function require_type($type) {
    require_login();
    if ($_SESSION["user_type"] !== $type) {
        header("Location: dashboard.php");
        exit;
    }
}

function current_user_id() { return $_SESSION["user_id"] ?? null; }
function current_user_type() { return $_SESSION["user_type"] ?? null; }
function current_user_name() { return $_SESSION["full_name"] ?? ""; }
function money($amount) { return "P" . number_format((float)$amount, 2); }
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8"); }
?>
