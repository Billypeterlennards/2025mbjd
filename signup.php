<?php
header("Content-Type: application/json; charset=UTF-8");
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Read raw JSON input
$data = json_decode(file_get_contents("php://input"), true);

// Validate
if (!isset($data['name']) || !isset($data['email']) || !isset($data['username']) || !isset($data['password'])) {
    echo json_encode(["success" => false, "message" => "Missing fields"]);
    exit();
}

$name = $data['name'];
$email = $data['email'];
$username = $data['username'];
$password = password_hash($data['password'], PASSWORD_DEFAULT);

// Database connection
$conn = new mysqli("localhost", "root", "", "mobileapp");
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed"]);
    exit();
}

// Check for existing user
$stmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
$stmt->bind_param("ss", $username, $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Username or email already exists"]);
    exit();
}
$stmt->close();

// Insert new user
$stmt = $conn->prepare("INSERT INTO users (name, email, username, password) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $username, $password);
if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Signup successful"]);
} else {
    echo json_encode(["success" => false, "message" => "Registration failed"]);
}
$stmt->close();
$conn->close();
?>
