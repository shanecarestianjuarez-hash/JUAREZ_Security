<?php
// Shared session + access-control helpers.
// Include this AFTER session_start() and db.php in every protected page.

function require_login() {
    if (!isset($_SESSION["user_id"])) {
        header("Location: index.php");
        exit;
    }

    // Idle timeout: end the session after 15 minutes without activity.
    require_once __DIR__ . "/security.php";
    $now = time();
    if (isset($_SESSION["last_activity"]) && ($now - $_SESSION["last_activity"]) > IDLE_TIMEOUT_SECONDS) {
        session_unset();
        session_destroy();
        header("Location: index.php?expired=1");
        exit;
    }
    $_SESSION["last_activity"] = $now;
}

function require_type($type) {
    require_login();
    if ($_SESSION["user_type"] !== $type) {
        header("Location: dashboard.php");
        exit;
    }
}

function current_user_id() {
    return $_SESSION["user_id"] ?? null;
}

function current_user_type() {
    return $_SESSION["user_type"] ?? null;
}

function current_user_name() {
    return $_SESSION["full_name"] ?? "";
}

function money($amount) {
    return "₱" . number_format((float)$amount, 2);
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
