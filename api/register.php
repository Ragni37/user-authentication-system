<?php
require_once "../config.php";

$data = json_decode(file_get_contents("php://input"), true);

$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');

// Validation
if(empty($name) || empty($email) || empty($password)){
    echo json_encode(["error" => "All fields are required"]);
    exit;
}

if(strlen($password) < 6){
    echo json_encode(["error" => "Password must be at least 6 characters"]);
    exit;
}

// Check if email exists
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);

if($stmt->rowCount() > 0){
    echo json_encode(["error" => "Email already exists"]);
    exit;
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert user
$stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->execute([$name, $email, $hashedPassword]);

echo json_encode(["success" => "User registered successfully"]);
?>