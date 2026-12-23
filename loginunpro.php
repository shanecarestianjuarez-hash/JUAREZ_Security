<?php
session_start();
require_once "db.php";
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") { echo json_encode(["success"=>false,"message"=>"Invalid request."]); exit; }

$email = trim($_POST["loginEmail"] ?? "");
$password = $_POST["password"] ?? "";

if ($email === "" || $password === "") {
    echo json_encode(["success" => false, "message" => "Please enter your email and password."]); exit;
}

$stmt = $conn->prepare("SELECT user_id, full_name, email, phone, user_type, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user || !password_verify($password, $user["password"])) {
    echo json_encode(["success" => false, "message" => "Invalid email or password."]); exit;
}

$_SESSION["user_id"] = $user["user_id"];
$_SESSION["full_name"] = $user["full_name"];
$_SESSION["email"] = $user["email"];
$_SESSION["phone"] = $user["phone"];
$_SESSION["user_type"] = $user["user_type"];

echo json_encode(["success" => true, "message" => "Login successful.", "redirect" => "dashboard.php"]);
$conn->close();
?>
