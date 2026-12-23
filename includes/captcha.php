<?php
// CAPTCHA helpers (server side). The answer is kept in the session, never sent to the browser.
const CAPTCHA_LENGTH         = 5;
const CAPTCHA_EXPIRY_SECONDS = 300;
// No 0/O/1/I/L so users are not confused by look-alike characters.
const CAPTCHA_ALPHABET       = "ABCDEFGHJKMNPQRSTUVWXYZ23456789";

function captcha_new_code() {
    $code = "";
    $max = strlen(CAPTCHA_ALPHABET) - 1;
    for ($i = 0; $i < CAPTCHA_LENGTH; $i++) {
        $code .= CAPTCHA_ALPHABET[random_int(0, $max)];
    }
    $_SESSION["captcha"] = ["hash" => hash("sha256", $code), "expires" => time() + CAPTCHA_EXPIRY_SECONDS];
    return $code;
}

// One-time check: the stored answer is destroyed whether or not the guess is right.
function captcha_verify($input) {
    $c = $_SESSION["captcha"] ?? null;
    unset($_SESSION["captcha"]);
    $input = strtoupper(preg_replace('/\s+/', '', (string)$input));
    if (!$c || $c["expires"] < time() || $input === "") return false;
    return hash_equals($c["hash"], hash("sha256", $input));
}

// Call at the top of an endpoint; sends a JSON error and stops if the CAPTCHA is wrong.
function captcha_require() {
    if (!captcha_verify($_POST["captcha"] ?? "")) {
        header("Content-Type: application/json");
        echo json_encode(["success" => false, "captcha_error" => true,
                          "message" => "Incorrect or expired CAPTCHA. Please try the new image."]);
        exit;
    }
}
