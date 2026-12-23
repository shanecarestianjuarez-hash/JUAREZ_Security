<?php
// Email OTP for Login and Registration.
// Pending state lives in the server session (code stored only as a hash), so no DB change is needed.
//   $_SESSION["otp_login"]    -> password was correct, waiting for the code
//   $_SESSION["otp_register"] -> registration validated, waiting for the code (account NOT created yet)
require_once __DIR__ . "/security.php";
require_once __DIR__ . "/mailer.php";

const OTP_RESEND_SECONDS = 30;   // wait between "Resend code" clicks
const OTP_MAX_RESENDS    = 3;    // resends allowed per pending OTP

function otp_generate() {
    return str_pad((string)random_int(0, 999999), 6, "0", STR_PAD_LEFT);
}

// Creates/refreshes the pending OTP in $_SESSION[$key], merging $extra. Returns the plain code (to email).
function otp_start($key, array $extra, $keepResends = false) {
    $old = $_SESSION[$key] ?? null;
    $otp = otp_generate();
    $_SESSION[$key] = $extra + [
        "hash"      => password_hash($otp, PASSWORD_DEFAULT),
        "expires"   => time() + OTP_EXPIRY_MINUTES * 60,
        "tries"     => 0,
        "last_sent" => time(),
        "resends"   => $keepResends && $old ? (int)$old["resends"] + 1 : 0,
    ];
    return $otp;
}

// Returns "ok", "invalid" (wrong code, tries left) or "dead" (expired / too many tries / nothing pending).
function otp_check($key, $input) {
    $p = $_SESSION[$key] ?? null;
    if (!$p || $p["expires"] < time() || $p["tries"] >= OTP_MAX_TRIES) {
        unset($_SESSION[$key]);
        return "dead";
    }
    if (!preg_match('/^\d{6}$/', (string)$input) || !password_verify($input, $p["hash"])) {
        $_SESSION[$key]["tries"]++;
        if ($_SESSION[$key]["tries"] >= OTP_MAX_TRIES) {
            unset($_SESSION[$key]);
            return "dead";
        }
        return "invalid";
    }
    return "ok";
}

// Seconds the user still has to wait before a resend (0 = allowed now).
function otp_resend_wait($key) {
    $p = $_SESSION[$key] ?? null;
    if (!$p) return 0;
    return max(0, OTP_RESEND_SECONDS - (time() - $p["last_sent"]));
}

function mask_email($email) {
    [$name, $domain] = array_pad(explode("@", $email, 2), 2, "");
    $keep = mb_substr($name, 0, min(2, max(1, mb_strlen($name) - 1)), "UTF-8");
    return $keep . str_repeat("*", max(2, mb_strlen($name, "UTF-8") - mb_strlen($keep, "UTF-8"))) . "@" . $domain;
}
