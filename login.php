<?php
require_once 'config.php';
require_once 'vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

// Start output buffering to prevent header issues
ob_start();

// Simple user database (in real app, use database)
$users = [
    'student1' => password_hash('password123', PASSWORD_DEFAULT),
    'teacher' => password_hash('secure456', PASSWORD_DEFAULT)
];

// Handle login request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Verify user exists
    if (isset($users[$username])) {
        if (password_verify($password, $users[$username])) {
            // Generate token
            $payload = [
                'user_id' => $username,
                'role' => ($username === 'teacher') ? 'teacher' : 'student',
                'iat' => time(),           // Issued at
                'exp' => time() + TOKEN_EXPIRY  // Expiration
            ];
            
            $token = JWT::encode($payload, SECRET_KEY, 'HS256');
            
            // Return token (can be in JSON or set as cookie)
            if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
                $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
                // AJAX request - return JSON
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'token' => $token,
                    'message' => 'Login successful'
                ]);
                exit;
            } else {
                // Traditional form - store token in cookie
                setcookie('auth_token', $token, time() + TOKEN_EXPIRY, '/', '', false, true);
                header('Location: dashboard.php');
                exit;
            }
        }
    }
    
    // Login failed
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
        $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Invalid credentials'
        ]);
        exit;
    } else {
        header('Location: index.html?error=1');
        exit;
    }
}
?>