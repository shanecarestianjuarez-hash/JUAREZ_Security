<?php
session_start();
require_once "db.php";
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") { echo json_encode(["success"=>false,"message"=>"Invalid request."]); exit; }

$fullName = trim($_POST["fullName"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$userType = trim($_POST["userType"] ?? "");
$password = $_POST["password"] ?? "";

if ($fullName === "" || $email === "" || $phone === "" || $userType === "" || $password === "") {
    echo json_encode(["success" => false, "message" => "Please complete all fields."]); exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["success" => false, "message" => "Please enter a valid email address."]); exit;
}
if (!in_array($userType, ["Customer", "Farmer"], true)) {
    echo json_encode(["success" => false, "message" => "Invalid user type."]); exit;
}
if (strlen($password) < 6) {
    echo json_encode(["success" => false, "message" => "Password must be at least 6 characters."]); exit;
}

$check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();
if ($check->num_rows > 0) { echo json_encode(["success"=>false,"message"=>"Email is already registered."]); exit; }
$check->close();

$hashed = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, user_type, password) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $fullName, $email, $phone, $userType, $hashed);
if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Registration successful. You can now log in."]);
} else {
    echo json_encode(["success" => false, "message" => "Registration failed. Please try again."]);
}
$stmt->close();
$conn->close();
?>
