<?php
require_once 'config.php';
require_once 'vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\ExpiredException;

function validateToken() {
    // Check for token in Authorization header or cookie
    $token = null;
    
    // Check Authorization header
    $headers = getallheaders();
    if (isset($headers['Authorization'])) {
        $auth = $headers['Authorization'];
        if (preg_match('/Bearer\s+(.*)$/i', $auth, $matches)) {
            $token = $matches[1];
        }
    }
    
    // Check cookie
    if (!$token && isset($_COOKIE['auth_token'])) {
        $token = $_COOKIE['auth_token'];
    }
    
    if (!$token) {
        header('Location: index.html?error=no_token');
        exit;
    }
    
    try {
        $decoded = JWT::decode($token, new Key(SECRET_KEY, 'HS256'));
        return (array) $decoded;
    } catch (ExpiredException $e) {
        header('Location: index.html?error=expired');
        exit;
    } catch (Exception $e) {
        header('Location: index.html?error=invalid');
        exit;
    }
}

// Validate token before accessing page
$userData = validateToken();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; }
        .info { background: #f0f0f0; padding: 15px; border-radius: 5px; }
        button { padding: 10px 20px; background: #dc3545; color: white; border: none; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Welcome to Dashboard</h2>
        <div class="info">
            <h3>User Information:</h3>
            <p><strong>User ID:</strong> <?php echo $userData['user_id']; ?></p>
            <p><strong>Role:</strong> <?php echo $userData['role']; ?></p>
            <p><strong>Token Issued:</strong> <?php echo date('Y-m-d H:i:s', $userData['iat']); ?></p>
            <p><strong>Token Expires:</strong> <?php echo date('Y-m-d H:i:s', $userData['exp']); ?></p>
        </div>
        
        <h3>AJAX Protected Resource Demo</h3>
        <button onclick="fetchProtectedData()">Fetch Protected Data</button>
        <div id="protectedData"></div>
        
        <p><a href="logout.php">Logout</a></p>
    </div>

    <script>
    function fetchProtectedData() {
        const token = localStorage.getItem('auth_token');
        
        fetch('api/protected-resource.php', {
            headers: {
                'Authorization': 'Bearer ' + token
            }
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('protectedData').innerHTML = 
                '<pre>' + JSON.stringify(data, null, 2) + '</pre>';
        });
    }
    </script>
</body>
</html>