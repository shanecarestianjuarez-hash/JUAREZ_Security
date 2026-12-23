<?php
// Minimal SMTP client (no Composer needed). Supports STARTTLS (587) and SSL (465) with AUTH LOGIN.
require_once __DIR__ . "/mail_config.php";

function mail_configured() {
    return SMTP_USER !== "" && SMTP_PASS !== "" && MAIL_FROM !== "";
}

function mail_log($msg) {
    @file_put_contents(__DIR__ . "/../mail_error.log", "[" . date("Y-m-d H:i:s") . "] " . $msg . "\n", FILE_APPEND);
}

function smtp_expect($fp, $codes) {
    $resp = "";
    while (($line = fgets($fp, 515)) !== false) {
        $resp .= $line;
        if (strlen($line) < 4 || $line[3] === " ") break;   // last line of a multi-line reply
    }
    $code = (int)substr($resp, 0, 3);
    if (!in_array($code, (array)$codes, true)) {
        throw new RuntimeException("SMTP said: " . trim($resp));
    }
    return $resp;
}

function smtp_cmd($fp, $cmd, $codes) {
    fwrite($fp, $cmd . "\r\n");
    return smtp_expect($fp, $codes);
}

// Returns true on success. Failures are written to mail_error.log (never shown to site visitors).
function send_mail($to, $subject, $textBody) {
    if (!mail_configured()) {
        mail_log("SMTP not configured. Fill in includes/mail_config.php");
        return false;
    }
    if (preg_match('/[\r\n]/', $to . $subject)) return false;   // header-injection guard

    $fp = null;
    try {
        $ctx = stream_context_create(["ssl" => ["verify_peer" => true, "verify_peer_name" => true]]);
        $remote = (SMTP_SECURE === "ssl" ? "ssl://" : "tcp://") . SMTP_HOST . ":" . SMTP_PORT;
        $fp = @stream_socket_client($remote, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $ctx);
        if (!$fp) throw new RuntimeException("Cannot connect to " . SMTP_HOST . ":" . SMTP_PORT . " ($errstr)");
        stream_set_timeout($fp, 15);

        smtp_expect($fp, 220);
        $host = $_SERVER["SERVER_NAME"] ?? "localhost";
        smtp_cmd($fp, "EHLO " . $host, 250);
        if (SMTP_SECURE === "tls") {
            smtp_cmd($fp, "STARTTLS", 220);
            if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new RuntimeException("TLS handshake failed");
            }
            smtp_cmd($fp, "EHLO " . $host, 250);
        }
        smtp_cmd($fp, "AUTH LOGIN", 334);
        smtp_cmd($fp, base64_encode(SMTP_USER), 334);
        smtp_cmd($fp, base64_encode(SMTP_PASS), 235);
        smtp_cmd($fp, "MAIL FROM:<" . MAIL_FROM . ">", 250);
        smtp_cmd($fp, "RCPT TO:<" . $to . ">", [250, 251]);
        smtp_cmd($fp, "DATA", 354);

        $headers = [
            "Date: " . date("r"),
            "From: " . MAIL_FROM_NAME . " <" . MAIL_FROM . ">",
            "To: <" . $to . ">",
            "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=",
            "MIME-Version: 1.0",
            "Content-Type: text/plain; charset=UTF-8",
            "Content-Transfer-Encoding: base64",
        ];
        $body = chunk_split(base64_encode($textBody));
        fwrite($fp, implode("\r\n", $headers) . "\r\n\r\n" . $body . "\r\n.\r\n");
        smtp_expect($fp, 250);
        smtp_cmd($fp, "QUIT", [221, 250]);
        fclose($fp);
        return true;
    } catch (Throwable $e) {
        mail_log($e->getMessage());
        if (is_resource($fp)) fclose($fp);
        return false;
    }
}

// $purpose: "reset" (forgot password), "login" or "register".
function send_otp_email($to, $otp, $minutes, $purpose = "reset") {
    $what = [
        "reset"    => "reset your password",
        "login"    => "log in",
        "register" => "finish creating your account",
    ][$purpose] ?? "verify your identity";
    $ignore = [
        "reset"    => "If you did not request a password reset, you can ignore this email and your password will stay the same.",
        "login"    => "If you did not try to log in, someone may know your password - please change it.",
        "register" => "If you did not try to sign up, you can ignore this email and no account will be created.",
    ][$purpose] ?? "If you did not request this, you can ignore this email.";
    $body = "Hello,\n\n"
          . "Your FarmFresh verification code to $what is: $otp\n\n"
          . "It expires in $minutes minutes. $ignore\n\n"
          . "Never share this code with anyone.\n\n- FarmFresh";
    return send_mail($to, "Your FarmFresh verification code", $body);
}
