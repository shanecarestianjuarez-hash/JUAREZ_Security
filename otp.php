<?php
// Step 2 of Login and Registration: verify (or resend) the emailed one-time code.
//   POST action = verify | resend,  purpose = login | register,  otp = 6 digits
session_start();
require_once "db.php";
require_once "includes/security.php";
require_once "includes/otp.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    json_out(["success" => false, "message" => "Invalid request."]);
}

$action  = $_POST["action"] ?? "";
$purpose = $_POST["purpose"] ?? "";
if (!in_array($purpose, ["login", "register"], true) || !in_array($action, ["verify", "resend"], true)) {
    json_out(["success" => false, "message" => "Invalid request."]);
}
$key = "otp_" . $purpose;
$restart = ["success" => false, "expired" => true,
            "message" => "Your code expired or was entered incorrectly too many times. Please start again."];

// ------------------------------------------------------------ resend
if ($action === "resend") {
    $p = $_SESSION[$key] ?? null;
    if (!$p) json_out($restart);

    $wait = otp_resend_wait($key);
    if ($wait > 0) json_out(["success" => false, "resend_in" => $wait, "message" => "Please wait $wait seconds before requesting another code."]);
    if ($p["resends"] >= OTP_MAX_RESENDS) {
        unset($_SESSION[$key]);
        json_out(["success" => false, "expired" => true, "message" => "Too many codes requested. Please start again."]);
    }

    if ($purpose === "login") {
        $s = $conn->prepare("SELECT email FROM users WHERE user_id = ?");
        $s->bind_param("i", $p["user_id"]);
        $s->execute();
        $row = $s->get_result()->fetch_assoc();
        $s->close();
        if (!$row) { unset($_SESSION[$key]); json_out($restart); }
        $to = $row["email"];
        $extra = ["user_id" => $p["user_id"], "lock_key" => $p["lock_key"]];
    } else {
        $to = $p["email"];
        $extra = ["email" => $p["email"], "pending" => $p["pending"]];
    }

    $otp = otp_start($key, $extra, true);
    if (!send_otp_email($to, $otp, OTP_EXPIRY_MINUTES, $purpose)) {
        mail_log("Resend OTP failed ($purpose)");
        json_out(["success" => false, "message" => "We could not send the email. Please try again."]);
    }
    json_out(["success" => true, "resend_in" => OTP_RESEND_SECONDS,
              "message" => "A new code was sent. The previous code no longer works."]);
}

// ------------------------------------------------------------ verify
$result = otp_check($key, trim($_POST["otp"] ?? ""));
if ($result === "dead") {
    // Wrong codes also count toward the per-IP block, like wrong passwords.
    if (isset($_POST["otp"])) {
        $ip = client_ip();
        $log = $conn->prepare("INSERT INTO login_attempts (ip) VALUES (?)");
        $log->bind_param("s", $ip);
        $log->execute();
        $log->close();
    }
    json_out($restart);
}
if ($result === "invalid") {
    $ip = client_ip();
    $log = $conn->prepare("INSERT INTO login_attempts (ip) VALUES (?)");
    $log->bind_param("s", $ip);
    $log->execute();
    $log->close();
    $left = OTP_MAX_TRIES - $_SESSION[$key]["tries"];
    json_out(["success" => false, "message" => "Incorrect code. $left attempt" . ($left === 1 ? "" : "s") . " left."]);
}

// Code is correct.
$p = $_SESSION[$key];
unset($_SESSION[$key]);

if ($purpose === "login") {
    $s = $conn->prepare("SELECT user_id, full_name, email, user_type FROM users WHERE user_id = ?");
    $s->bind_param("i", $p["user_id"]);
    $s->execute();
    $user = $s->get_result()->fetch_assoc();
    $s->close();
    if (!$user) json_out($restart);

    $clear = $conn->prepare("DELETE FROM login_lock WHERE lock_key = ?");
    $clear->bind_param("s", $p["lock_key"]);
    $clear->execute();
    $clear->close();

    session_regenerate_id(true);
    $_SESSION["user_id"] = $user["user_id"];
    $_SESSION["full_name"] = $user["full_name"];
    $_SESSION["email"] = $user["email"];
    $_SESSION["user_type"] = $user["user_type"];
    $_SESSION["last_activity"] = time();

    json_out(["success" => true, "message" => "Login successful!", "user_type" => $user["user_type"]]);
}

// register: create the account now
$d = $p["pending"];
try {
    $conn->begin_transaction();
    $stmt = $conn->prepare(
        "INSERT INTO users (username, full_name, email, phone, age, gender, purok, barangay, user_type, password)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("ssssisssss", $d["username"], $d["full_name"], $d["email"], $d["phone"],
                      $d["age"], $d["gender"], $d["purok"], $d["barangay"], $d["user_type"], $d["password"]);
    $stmt->execute();
    $newId = $conn->insert_id;
    $stmt->close();

    $qa = $conn->prepare("INSERT INTO user_security_answers (user_id, question_id, answer_hash) VALUES (?, ?, ?)");
    foreach ($d["q_ids"] as $i => $qid) {
        $qa->bind_param("iis", $newId, $qid, $d["a_hashes"][$i]);
        $qa->execute();
    }
    $qa->close();
    $conn->commit();
    json_out(["success" => true, "message" => "Email verified! Account created successfully. You can now login."]);
} catch (mysqli_sql_exception $e) {
    $conn->rollback();
    $msg = $e->getCode() === 1062 ? "That email or username was just registered by someone else. Please start again." : "Registration failed. Please try again.";
    json_out(["success" => false, "expired" => true, "message" => $msg]);
}
