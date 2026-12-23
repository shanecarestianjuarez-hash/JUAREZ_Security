<?php
// Central security rules for FarmFresh. Change a value here and every page follows it.

// ---- Account field rules -------------------------------------------------
const USERNAME_MIN        = 6;
const USERNAME_MAX        = 20;
const PASSWORD_MIN        = 8;
const NAME_MAX            = 50;      // max length of each name field
const ANSWER_MAX          = 100;     // max length of a security-question answer
const AGE_MIN             = 18;      // youngest age that can register
const AGE_MAX             = 120;
const PLACE_MAX           = 50;      // max length of Purok / Barangay

// ---- Login protection ----------------------------------------------------
const FORGOT_AFTER_FAILS  = 2;       // failed log-ins before "Forgot Password?" appears
const LOCKOUT_STEP        = 3;       // every 3 failed log-ins triggers the next lockout tier
const LOCKOUT_SECONDS     = [15, 30, 60];   // tier 1, tier 2, tier 3 (tier 3 repeats)
// (so the user gets LOCKOUT_STEP = 3 wrong-password attempts before each lockout)
const IP_BLOCK_THRESHOLD  = 10;      // failures from one IP (any account) ...
const IP_BLOCK_WINDOW_MIN = 10;      // ... within this many minutes => IP blocked

// ---- OTP / session -------------------------------------------------------
const OTP_EXPIRY_MINUTES  = 5;
const OTP_MAX_TRIES       = 5;
const IDLE_TIMEOUT_SECONDS = 900;    // 15 minutes
const AUTH_QUESTION_COUNT = 3;       // user picks 3 different questions
const RESET_RESEND_SECONDS = 30;     // Reset Password: wait between "Resend code" clicks
const RESET_MAX_RESENDS    = 3;      // Reset Password: resends allowed per request

// The OTP is emailed to the user's registered address (SMTP settings: includes/mail_config.php).

// ---- Authentication question bank (Section 5) ----------------------------
// Replace/extend with the exact questions from your requirements document.
// Keep the numeric IDs stable once users have registered.
const SECURITY_QUESTIONS = [
    1  => "What was the name of your first pet?",
    2  => "What is your mother's maiden name?",
    3  => "What was the name of your elementary school?",
    4  => "In what city were you born?",
    5  => "What was the make of your first car?",
    6  => "What is the name of your favorite teacher?",
    7  => "What is your favorite food?",
    8  => "What street did you grow up on?",
    9  => "What was your childhood nickname?",
    10 => "What is the title of your favorite book?",
];

function client_ip() {
    return $_SERVER["REMOTE_ADDR"] ?? "0.0.0.0";
}

function valid_username($u) {
    $len = strlen($u);
    return $len >= USERNAME_MIN && $len <= USERNAME_MAX && preg_match('/^[A-Za-z_]+$/', $u) === 1;
}

// Purok / Barangay: letters (any language), digits, spaces and . , - ' # / only.
function valid_place($v) {
    return $v !== "" && mb_strlen($v, "UTF-8") <= PLACE_MAX
        && preg_match('/^[\p{L}\p{N}\s.,\-\'#\/]+$/u', $v) === 1;
}

const GENDERS = ["Male", "Female", "Prefer not to say"];

function valid_gender($v) {
    return in_array($v, GENDERS, true);
}

function valid_age($v) {
    return preg_match('/^\d{1,3}$/', (string)$v) === 1 && (int)$v >= AGE_MIN && (int)$v <= AGE_MAX;
}

// Wrong-password attempts the user still has before the next lockout.
function attempts_left($failCount) {
    return LOCKOUT_STEP - ($failCount % LOCKOUT_STEP);
}

function password_error($pw) {
    if (strlen($pw) < PASSWORD_MIN || !preg_match("/[A-Za-z]/", $pw) || !preg_match("/\d/", $pw)) {
        return "Password must be at least " . PASSWORD_MIN . " characters and include a letter and number.";
    }
    return null;
}

function normalize_answer($a) {
    return mb_strtolower(preg_replace('/\s+/u', ' ', trim($a)), 'UTF-8');
}

// Seconds of lockout that the Nth consecutive failure earns (0 = none).
function lockout_for_failures($failCount) {
    if ($failCount < LOCKOUT_STEP || $failCount % LOCKOUT_STEP !== 0) return 0;
    $tier = min(intdiv($failCount, LOCKOUT_STEP), count(LOCKOUT_SECONDS));
    return LOCKOUT_SECONDS[$tier - 1];
}

function json_out($data) {
    header("Content-Type: application/json");
    echo json_encode($data);
    exit;
}
