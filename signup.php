<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $name = trim($data['name'] ?? '');
    $email = trim($data['email'] ?? '');
    $role = $data['role'] ?? '';
    $password = $data['password'] ?? '';

    if (empty($name) || empty($email) || empty($role)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }

    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => false, 'message' => 'Email already registered!']);
        exit;
    }

    // Hash password only if not Student
    $hashedPassword = ($role === 'Student') ? null : password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, role, password) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $role, $hashedPassword]);

        echo json_encode([
            'success' => true,
            'message' => $role === 'Student' 
                ? 'Student registered! You can now login with face recognition.' 
                : ucfirst($role) . ' registered successfully!'
        ]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Registration failed']);
    }
}
?>