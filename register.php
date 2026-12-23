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

captcha_require();

$fullName = trim($_POST["fullName"] ?? "");
$username = trim($_POST["username"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$userType = trim($_POST["userType"] ?? "");
$password = $_POST["password"] ?? "";
$age = trim($_POST["age"] ?? "");
$gender = trim($_POST["gender"] ?? "");
$purok = trim(preg_replace('/\s+/u', " ", $_POST["purok"] ?? ""));
$barangay = trim(preg_replace('/\s+/u', " ", $_POST["barangay"] ?? ""));

if ($fullName === "" || $username === "" || $email === "" || $phone === "" || $userType === "" || $password === ""
    || $age === "" || $gender === "" || $purok === "" || $barangay === "") {
    echo json_encode(["success" => false, "message" => "Please complete all fields."]);
    exit;
}

if (mb_strlen($fullName, "UTF-8") > NAME_MAX) {
    echo json_encode(["success" => false, "message" => "Full name must be at most " . NAME_MAX . " characters."]);
    exit;
}

if (!valid_username($username)) {
    echo json_encode(["success" => false, "message" => "Username must be " . USERNAME_MIN . "-" . USERNAME_MAX . " characters (letters and underscore only, no numbers)."]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["success" => false, "message" => "Please enter a valid email address."]);
    exit;
}

if (!valid_age($age)) {
    echo json_encode(["success" => false, "message" => "Age must be a number from " . AGE_MIN . " to " . AGE_MAX . "."]);
    exit;
}

if (!valid_gender($gender)) {
    echo json_encode(["success" => false, "message" => "Please select a valid gender."]);
    exit;
}

if (!valid_place($purok)) {
    echo json_encode(["success" => false, "message" => "Please enter a valid Purok (max " . PLACE_MAX . " characters)."]);
    exit;
}

if (!valid_place($barangay)) {
    echo json_encode(["success" => false, "message" => "Please enter a valid Barangay (max " . PLACE_MAX . " characters)."]);
    exit;
}

if (!in_array($userType, ["Customer", "Farmer"], true)) {
    echo json_encode(["success" => false, "message" => "Invalid user type."]);
    exit;
}

if ($err = password_error($password)) {
    echo json_encode(["success" => false, "message" => $err]);
    exit;
}

// Authentication questions: exactly 3, all different, all from the bank, all answered.
$qIds = [];
$answers = [];
for ($i = 1; $i <= AUTH_QUESTION_COUNT; $i++) {
    $qid = (int)($_POST["question$i"] ?? 0);
    $ans = normalize_answer($_POST["answer$i"] ?? "");
    if (!isset(SECURITY_QUESTIONS[$qid])) {
        echo json_encode(["success" => false, "message" => "Please choose all " . AUTH_QUESTION_COUNT . " authentication questions."]);
        exit;
    }
    if ($ans === "" || mb_strlen($ans, "UTF-8") > ANSWER_MAX) {
        echo json_encode(["success" => false, "message" => "Please answer every authentication question (max " . ANSWER_MAX . " characters)."]);
        exit;
    }
    $qIds[] = $qid;
    $answers[] = $ans;
}
if (count(array_unique($qIds)) !== AUTH_QUESTION_COUNT) {
    echo json_encode(["success" => false, "message" => "Please pick " . AUTH_QUESTION_COUNT . " different authentication questions."]);
    exit;
}

$check = $conn->prepare("SELECT email, username FROM users WHERE email = ? OR username = ?");
$check->bind_param("ss", $email, $username);
$check->execute();
$existing = $check->get_result();
while ($row = $existing->fetch_assoc()) {
    if (strcasecmp($row["email"], $email) === 0) {
        echo json_encode(["success" => false, "message" => "Email is already registered."]);
        exit;
    }
    echo json_encode(["success" => false, "message" => "Username is already taken."]);
    exit;
}
$check->close();

// Do NOT create the account yet. Stage it (password and answers already hashed) and email a code.
// The account is only inserted by otp.php after the code is verified.
if (!mail_configured()) {
    echo json_encode(["success" => false, "message" => "Email service is not set up yet. Ask the administrator to fill in includes/mail_config.php."]);
    exit;
}

$answerHashes = [];
foreach ($answers as $a) $answerHashes[] = password_hash($a, PASSWORD_DEFAULT);

unset($_SESSION["otp_login"], $_SESSION["user_id"]);
$otp = otp_start("otp_register", [
    "email"     => $email,
    "pending"   => [
        "username"  => $username,
        "full_name" => $fullName,
        "email"     => $email,
        "phone"     => $phone,
        "age"       => (int)$age,
        "gender"    => $gender,
        "purok"     => $purok,
        "barangay"  => $barangay,
        "user_type" => $userType,
        "password"  => password_hash($password, PASSWORD_DEFAULT),
        "q_ids"     => $qIds,
        "a_hashes"  => $answerHashes,
    ],
]);

if (!send_otp_email($email, $otp, OTP_EXPIRY_MINUTES, "register")) {
    unset($_SESSION["otp_register"]);
    mail_log("Registration OTP email failed for " . $email);
    echo json_encode(["success" => false, "message" => "We could not send the verification email. Check the address and try again."]);
    exit;
}

echo json_encode([
    "success" => true,
    "otp_required" => true,
    "purpose" => "register",
    "email" => mask_email($email),
    "expiry_minutes" => OTP_EXPIRY_MINUTES,
    "resend_in" => OTP_RESEND_SECONDS,
    "message" => "We sent a 6-digit code to your email. Enter it to finish creating your account."
]);

$conn->close();
?>
