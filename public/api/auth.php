<?php
session_start();
require_once __DIR__ . '/../../src/config/database.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($input['action'] ?? '') === 'login') {
    $db   = Database::getInstance();
    $stmt = $db->query("SELECT * FROM users WHERE email = ?", [
        filter_var($input['email'], FILTER_SANITIZE_EMAIL)
    ]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($input['password'], $user['password'])) {
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        $redirectMap = ['admin' => 'admin', 'hr' => 'hr'];
        $redirect = $redirectMap[$user['role']] ?? 'dashboard';

        echo json_encode([
            'success'  => true,
            'role'     => $user['role'],
            'redirect' => $redirect,
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
    }
}
?>