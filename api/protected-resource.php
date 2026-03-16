<?php
require_once '../config.php';
require_once '../vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

function sendJsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Get token from Authorization header
$headers = getallheaders();
$token = null;

if (isset($headers['Authorization'])) {
    $auth = $headers['Authorization'];
    if (preg_match('/Bearer\s+(.*)$/i', $auth, $matches)) {
        $token = $matches[1];
    }
}

if (!$token) {
    sendJsonResponse(['error' => 'No token provided'], 401);
}

try {
    $decoded = JWT::decode($token, new Key(SECRET_KEY, 'HS256'));
    $userData = (array) $decoded;
    
    // Token is valid - return protected data
    sendJsonResponse([
        'success' => true,
        'message' => 'Protected data accessed successfully',
        'user' => $userData,
        'data' => [
            'secret_message' => 'This is confidential information!',
            'timestamp' => time(),
            'random_number' => rand(1, 100)
        ]
    ]);
    
} catch (Exception $e) {
    sendJsonResponse(['error' => 'Invalid or expired token'], 401);
}
?>