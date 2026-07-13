<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/functions.php';

$action = $_GET['action'] ?? (json_decode(file_get_contents('php://input'), true)['action'] ?? '');

switch ($action) {
    case 'logout':
        session_destroy();
        header('Location: /sports%20e%20commerce/index.php');
        exit;

    case 'check':
        echo json_encode([
            'logged_in' => isLoggedIn(),
            'user_name' => $_SESSION['user_name'] ?? null,
            'role'      => $_SESSION['user_role'] ?? null,
        ]);
        break;

    default:
        header('Location: /sports%20e%20commerce/login.php');
        exit;
}
