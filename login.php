<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $email = trim($data['email'] ?? '');
    $role = $data['role'] ?? '';
    $password = $data['password'] ?? '';

    if (empty($email) || empty($role)) {
        echo json_encode(['success' => false, 'message' => 'Email and role required']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = ?");
    $stmt->execute([$email, $role]);
    $user = $stmt->fetch();

    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'User not found or wrong role']);
        exit;
    }

    // Student uses face login → skip password check
    if ($role === 'Student') {
        session_start();
        $_SESSION['user'] = $user;
        echo json_encode([
            'success' => true,
            'message' => 'Student logged in successfully!',
            'redirect' => 'student-dashboard.html'
        ]);
    } 
    // Admin/Lecturer → check password
    else {
        if (password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['user'] = $user;
            $redirect = $role === 'Admin' ? 'admin-dashboard.html' : 'lecture-dashboard.html';
            echo json_encode([
                'success' => true,
                'message' => ucfirst($role) . ' logged in!',
                'redirect' => $redirect
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Wrong password']);
        }
    }
}
?>