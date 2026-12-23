<?php
// Password recovery: (1) request OTP -> (2) verify OTP -> (3) answer the 3
// authentication questions and set a new password.
session_start();
require_once "db.php";
require_once "includes/security.php";
require_once "includes/captcha.php";
require_once "includes/mailer.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    json_out(["success" => false, "message" => "Invalid request."]);
}

$action = $_POST["action"] ?? "";
$identifier = trim($_POST["identifier"] ?? "");

function find_user($conn, $identifier) {
    $s = $conn->prepare("SELECT user_id, email FROM users WHERE email = ? OR username = ?");
    $s->bind_param("ss", $identifier, $identifier);
    $s->execute();
    $u = $s->get_result()->fetch_assoc();
    $s->close();
    return $u;
}

// Creates a fresh reset code for $user (replacing any old one) and emails it to the registered address.
// Does nothing for unknown users or users without authentication questions.
function send_reset_otp($conn, $user) {
    if (!$user) return;

    $has = $conn->prepare("SELECT COUNT(*) c FROM user_security_answers WHERE user_id = ?");
    $has->bind_param("i", $user["user_id"]);
    $has->execute();
    $hasQuestions = (int)$has->get_result()->fetch_assoc()["c"] === AUTH_QUESTION_COUNT;
    $has->close();
    if (!$hasQuestions) return;

    $otp = str_pad((string)random_int(0, 999999), 6, "0", STR_PAD_LEFT);
    $hash = password_hash($otp, PASSWORD_DEFAULT);

    $del = $conn->prepare("DELETE FROM password_resets WHERE user_id = ?");
    $del->bind_param("i", $user["user_id"]);
    $del->execute();
    $del->close();

    $ins = $conn->prepare(
        "INSERT INTO password_resets (user_id, otp_hash, expires_at)
         VALUES (?, ?, DATE_ADD(NOW(), INTERVAL " . OTP_EXPIRY_MINUTES . " MINUTE))"
    );
    $ins->bind_param("is", $user["user_id"], $hash);
    $ins->execute();
    $ins->close();

    // The code is ONLY sent to the email the user registered with - never returned to the page.
    if (!send_otp_email($user["email"], $otp, OTP_EXPIRY_MINUTES)) {
        mail_log("OTP email failed for user_id " . $user["user_id"]);
    }
}

// ------------------------------------------------------------ step 1
if ($action === "request") {
    if ($identifier === "") {
        json_out(["success" => false, "message" => "Please enter your email or username."]);
    }
    captcha_require();
    if (!mail_configured()) {
        json_out(["success" => false, "message" => "Email service is not set up yet. Ask the administrator to fill in includes/mail_config.php."]);
    }

    $user = find_user($conn, $identifier);
    $out = ["success" => true, "message" => "If that account exists, a one-time code has been sent. It expires in " . OTP_EXPIRY_MINUTES . " minutes."];

    send_reset_otp($conn, $user);

    // Remember this request (even for unknown accounts, so the reply never reveals if one exists)
    // so "Resend code" can be offered without asking for the CAPTCHA again.
    $_SESSION["pw_otp_req"] = ["identifier" => $identifier, "last_sent" => time(), "resends" => 0];
    $out["resend_in"] = RESET_RESEND_SECONDS;
    json_out($out);
}

// ------------------------------------------------------------ resend code (step 2)
if ($action === "resend") {
    $req = $_SESSION["pw_otp_req"] ?? null;
    if (!$req) {
        json_out(["success" => false, "expired" => true, "message" => "Your request expired. Please start again."]);
    }

    $wait = max(0, RESET_RESEND_SECONDS - (time() - $req["last_sent"]));
    if ($wait > 0) {
        json_out(["success" => false, "resend_in" => $wait, "message" => "Please wait $wait seconds before requesting another code."]);
    }
    if ($req["resends"] >= RESET_MAX_RESENDS) {
        unset($_SESSION["pw_otp_req"]);
        json_out(["success" => false, "expired" => true, "message" => "Too many codes requested. Please start again."]);
    }
    if (!mail_configured()) {
        json_out(["success" => false, "message" => "Email service is not set up yet. Ask the administrator to fill in includes/mail_config.php."]);
    }

    // Always use the identifier stored from step 1, never one sent by the browser.
    send_reset_otp($conn, find_user($conn, $req["identifier"]));
    $_SESSION["pw_otp_req"]["last_sent"] = time();
    $_SESSION["pw_otp_req"]["resends"]++;

    json_out(["success" => true, "resend_in" => RESET_RESEND_SECONDS,
              "message" => "A new code was sent. The previous code no longer works."]);
}

// ------------------------------------------------------------ step 2
if ($action === "verify_otp") {
    $otp = trim($_POST["otp"] ?? "");
    $fail = ["success" => false, "message" => "Invalid or expired code."];

    $user = $identifier !== "" ? find_user($conn, $identifier) : null;
    if (!$user || !preg_match('/^\d{6}$/', $otp)) json_out($fail);

    $s = $conn->prepare(
        "SELECT reset_id, otp_hash, attempts FROM password_resets
         WHERE user_id = ? AND expires_at > NOW()"
    );
    $s->bind_param("i", $user["user_id"]);
    $s->execute();
    $row = $s->get_result()->fetch_assoc();
    $s->close();

    if (!$row || $row["attempts"] >= OTP_MAX_TRIES) json_out($fail);

    if (!password_verify($otp, $row["otp_hash"])) {
        $u = $conn->prepare("UPDATE password_resets SET attempts = attempts + 1 WHERE reset_id = ?");
        $u->bind_param("i", $row["reset_id"]);
        $u->execute();
        $u->close();
        json_out($fail);
    }

    $d = $conn->prepare("DELETE FROM password_resets WHERE reset_id = ?");
    $d->bind_param("i", $row["reset_id"]);
    $d->execute();
    $d->close();

    $q = $conn->prepare("SELECT question_id FROM user_security_answers WHERE user_id = ? ORDER BY question_id");
    $q->bind_param("i", $user["user_id"]);
    $q->execute();
    $ids = array_map("intval", array_column($q->get_result()->fetch_all(MYSQLI_ASSOC), "question_id"));
    $q->close();

    unset($_SESSION["pw_otp_req"]);
    session_regenerate_id(true);
    $_SESSION["pw_reset"] = [
        "user_id" => (int)$user["user_id"],
        "question_ids" => $ids,
        "expires" => time() + 600,
        "tries" => 0,
    ];

    $questions = [];
    foreach ($ids as $id) $questions[] = SECURITY_QUESTIONS[$id] ?? "Security question";
    json_out(["success" => true, "message" => "Code verified.", "questions" => $questions]);
}

// ------------------------------------------------------------ step 3
if ($action === "reset") {
    $st = $_SESSION["pw_reset"] ?? null;
    if (!$st || $st["expires"] < time()) {
        unset($_SESSION["pw_reset"]);
        json_out(["success" => false, "expired" => true, "message" => "Your reset session expired. Please start again."]);
    }

    $password = $_POST["password"] ?? "";
    if ($err = password_error($password)) {
        json_out(["success" => false, "message" => $err]);
    }

    if ($st["tries"] >= OTP_MAX_TRIES) {
        unset($_SESSION["pw_reset"]);
        json_out(["success" => false, "expired" => true, "message" => "Too many incorrect answers. Please start again."]);
    }

    $s = $conn->prepare("SELECT question_id, answer_hash FROM user_security_answers WHERE user_id = ?");
    $s->bind_param("i", $st["user_id"]);
    $s->execute();
    $hashes = array_column($s->get_result()->fetch_all(MYSQLI_ASSOC), "answer_hash", "question_id");
    $s->close();

    $allOk = count($st["question_ids"]) === AUTH_QUESTION_COUNT;
    foreach ($st["question_ids"] as $i => $qid) {
        $given = normalize_answer($_POST["answer" . ($i + 1)] ?? "");
        if ($given === "" || !isset($hashes[$qid]) || !password_verify($given, $hashes[$qid])) {
            $allOk = false;
        }
    }

    if (!$allOk) {
        $_SESSION["pw_reset"]["tries"]++;
        json_out(["success" => false, "message" => "One or more answers are incorrect."]);
    }

    $newHash = password_hash($password, PASSWORD_DEFAULT);
    $u = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
    $u->bind_param("si", $newHash, $st["user_id"]);
    $u->execute();
    $u->close();

    $key = "u:" . $st["user_id"];
    $c = $conn->prepare("DELETE FROM login_lock WHERE lock_key = ?");
    $c->bind_param("s", $key);
    $c->execute();
    $c->close();

    unset($_SESSION["pw_reset"]);
    json_out(["success" => true, "message" => "Password updated. You can now login."]);
}

json_out(["success" => false, "message" => "Invalid request."]);
