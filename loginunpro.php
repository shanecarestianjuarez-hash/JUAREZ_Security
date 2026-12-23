<?php
session_start();
require_once "db.php";
require_once "includes/security.php";
require_once "includes/captcha.php";
require_once "includes/otp.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["success" => false, "message" => "Invalid request."]);
    exit;
}

$loginEmail = trim($_POST["loginEmail"] ?? "");
$password = $_POST["password"] ?? "";

if ($loginEmail === "" || $password === "") {
    echo json_encode(["success" => false, "message" => "Please enter your email and password."]);
    exit;
}

captcha_require();

$ip = client_ip();

// ---- IP block: too many failures from this IP (any account) in the window ----
$ipCheck = $conn->prepare(
    "SELECT COUNT(*) AS c FROM login_attempts
     WHERE ip = ? AND attempted_at > DATE_SUB(NOW(), INTERVAL " . IP_BLOCK_WINDOW_MIN . " MINUTE)"
);
$ipCheck->bind_param("s", $ip);
$ipCheck->execute();
$ipFails = (int)$ipCheck->get_result()->fetch_assoc()["c"];
$ipCheck->close();

if ($ipFails >= IP_BLOCK_THRESHOLD) {
    echo json_encode([
        "success" => false,
        "blocked" => true,
        "message" => "Too many failed login attempts from your network. Please try again in a few minutes."
    ]);
    exit;
}

// ---- Find the account (email OR username) ----
$stmt = $conn->prepare("SELECT user_id, full_name, email, phone, user_type, password FROM users WHERE email = ? OR username = ?");
$stmt->bind_param("ss", $loginEmail, $loginEmail);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Lockouts are tracked per account (or per typed name if it does not exist,
// so the response never reveals whether an account exists).
$lockKey = $user ? "u:" . $user["user_id"] : "x:" . mb_strtolower(mb_substr($loginEmail, 0, 100, "UTF-8"), "UTF-8");

$lk = $conn->prepare(
    "SELECT failed_count, GREATEST(0, TIMESTAMPDIFF(SECOND, NOW(), locked_until)) AS remaining
     FROM login_lock WHERE lock_key = ?"
);
$lk->bind_param("s", $lockKey);
$lk->execute();
$lock = $lk->get_result()->fetch_assoc();
$lk->close();

$failedCount = (int)($lock["failed_count"] ?? 0);
$remaining = (int)($lock["remaining"] ?? 0);

if ($remaining > 0) {
    echo json_encode([
        "success" => false,
        "locked_seconds" => $remaining,
        "attempts_left" => 0,
        "max_attempts" => LOCKOUT_STEP,
        "show_forgot" => $failedCount >= FORGOT_AFTER_FAILS,
        "message" => "Too many failed attempts. Please try again in $remaining seconds."
    ]);
    exit;
}

// ---- Wrong credentials ----
if (!$user || !password_verify($password, $user["password"])) {
    $log = $conn->prepare("INSERT INTO login_attempts (ip) VALUES (?)");
    $log->bind_param("s", $ip);
    $log->execute();
    $log->close();
    $conn->query("DELETE FROM login_attempts WHERE attempted_at < DATE_SUB(NOW(), INTERVAL 1 DAY)");

    $up = $conn->prepare(
        "INSERT INTO login_lock (lock_key, failed_count) VALUES (?, 1)
         ON DUPLICATE KEY UPDATE failed_count = failed_count + 1"
    );
    $up->bind_param("s", $lockKey);
    $up->execute();
    $up->close();

    $failedCount++;
    $lockSecs = lockout_for_failures($failedCount);
    if ($lockSecs > 0) {
        $set = $conn->prepare("UPDATE login_lock SET locked_until = DATE_ADD(NOW(), INTERVAL ? SECOND) WHERE lock_key = ?");
        $set->bind_param("is", $lockSecs, $lockKey);
        $set->execute();
        $set->close();
    }

    $left = $lockSecs > 0 ? 0 : attempts_left($failedCount);
    $message = "Invalid email or password.";
    if ($lockSecs > 0) {
        $message .= " Too many failed attempts. Please try again in $lockSecs seconds.";
    }

    echo json_encode([
        "success" => false,
        "message" => $message,
        "locked_seconds" => $lockSecs,
        "attempts_left" => $left,
        "max_attempts" => LOCKOUT_STEP,
        "show_forgot" => $failedCount >= FORGOT_AFTER_FAILS
    ]);
    exit;
}

// ---- Password correct: do NOT log in yet. Email a one-time code first (verified in otp.php). ----
if (!mail_configured()) {
    echo json_encode(["success" => false, "message" => "Email service is not set up yet. Ask the administrator to fill in includes/mail_config.php."]);
    exit;
}

unset($_SESSION["user_id"], $_SESSION["otp_register"]);
$otp = otp_start("otp_login", ["user_id" => (int)$user["user_id"], "lock_key" => $lockKey]);

if (!send_otp_email($user["email"], $otp, OTP_EXPIRY_MINUTES, "login")) {
    unset($_SESSION["otp_login"]);
    mail_log("Login OTP email failed for user_id " . $user["user_id"]);
    echo json_encode(["success" => false, "message" => "We could not send the verification email. Please try again later."]);
    exit;
}

echo json_encode([
    "success" => true,
    "otp_required" => true,
    "purpose" => "login",
    "email" => mask_email($user["email"]),
    "expiry_minutes" => OTP_EXPIRY_MINUTES,
    "resend_in" => OTP_RESEND_SECONDS,
    "message" => "Password accepted. Enter the code we emailed you."
]);

$conn->close();
?>
