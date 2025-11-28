<?php
header("Content-Type: application/json");
require_once "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

$email = filter_var($data['email'], FILTER_VALIDATE_EMAIL);
$password = $data['password'];

if (!$email) {
    echo json_encode(["message" => "Invalid email"]);
    exit;
}

if (strlen($password) < 8) {
    echo json_encode(["message" => "Password must be at least 8 characters"]);
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("INSERT INTO users (email, password_hash) VALUES (?, ?)");
    $stmt->execute([$email, $hash]);

    echo json_encode(["message" => "Registration successful"]);
} 
catch (PDOException $e) {
    echo json_encode(["message" => "Email already exists"]);
}
?>
