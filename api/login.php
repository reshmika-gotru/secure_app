<?php
header("Content-Type: application/json");
session_start();
require_once "../config/db.php";

$data = json_decode(file_get_contents('php://input'), true);

$email = $data['email'];
$password = $data['password'];

$stmt = $pdo->prepare("SELECT id, password_hash FROM users WHERE email = ? LIMIT 1");
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user) {
    echo json_encode(["message" => "Invalid email or password"]);
    exit;
}

if (!password_verify($password, $user['password_hash'])) {
    echo json_encode(["message" => "Invalid email or password"]);
    exit;
}

session_regenerate_id(true);
$_SESSION['user_id'] = $user['id'];

echo json_encode(["message" => "Login successful"]);
exit;
