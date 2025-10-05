<?php
// DVPS - REST API Lab
header('Content-Type: application/json');

require_once '../../config/database.php';

$vuln = $_GET['vuln'] ?? 'auth';
$endpoint = $_GET['endpoint'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

// Simulated database
$users = [
    1 => ['id' => 1, 'username' => 'admin', 'email' => 'admin@dvps.com', 'role' => 'admin', 'api_key' => 'secret123'],
    2 => ['id' => 2, 'username' => 'user1', 'email' => 'user1@dvps.com', 'role' => 'user', 'api_key' => 'userkey456'],
    3 => ['id' => 3, 'username' => 'user2', 'email' => 'user2@dvps.com', 'role' => 'user', 'api_key' => 'userkey789']
];

$products = [
    1 => ['id' => 1, 'name' => 'Laptop', 'price' => 999, 'stock' => 10],
    2 => ['id' => 2, 'name' => 'Phone', 'price' => 499, 'stock' => 25],
    3 => ['id' => 3, 'name' => 'Tablet', 'price' => 299, 'stock' => 15]
];

$response = [];

// Authentication check (vulnerable)
function checkAuth($vulnType) {
    global $users;

    switch($vulnType) {
        case 'none':
            return true; // No authentication

        case 'weak':
            // Weak API key check
            $apiKey = $_GET['api_key'] ?? $_SERVER['HTTP_X_API_KEY'] ?? '';
            foreach ($users as $user) {
                if ($user['api_key'] === $apiKey) {
                    return $user;
                }
            }
            return false;

        case 'bypass':
            // Authentication bypass vulnerable
            $userId = $_GET['user_id'] ?? $_SERVER['HTTP_USER_ID'] ?? '';
            if ($userId === 'admin' || $userId === '1') {
                return $users[1]; // Return admin user
            }
            return isset($users[$userId]) ? $users[$userId] : false;
    }

    return false;
}

// Handle different endpoints
switch($endpoint) {
    case 'users':
        $auth = checkAuth($vuln);
        if (!$auth) {
            http_response_code(401);
            $response = ['error' => 'Unauthorized'];
            break;
        }

        if ($method === 'GET') {
            // IDOR vulnerability
            $userId = $_GET['id'] ?? '';
            if ($userId) {
                if (isset($users[$userId])) {
                    $response = ['user' => $users[$userId]];
                } else {
                    $response = ['error' => 'User not found'];
                }
            } else {
                $response = ['users' => $users];
            }
        }
        break;

    case 'products':
        if ($method === 'GET') {
            $productId = $_GET['id'] ?? '';
            if ($productId) {
                if (isset($products[$productId])) {
                    $response = ['product' => $products[$productId]];
                } else {
                    $response = ['error' => 'Product not found'];
                }
            } else {
                $response = ['products' => $products];
            }
        }
        break;

    case 'admin':
        $auth = checkAuth($vuln);
        if (!$auth || $auth['role'] !== 'admin') {
            http_response_code(403);
            $response = ['error' => 'Forbidden: Admin access required'];
            break;
        }

        if ($method === 'GET') {
            $response = ['message' => 'Welcome to admin panel', 'stats' => ['total_users' => count($users), 'total_products' => count($products)]];
        }
        break;

    default:
        $response = [
            'endpoints' => [
                '/api/rest_api.php?endpoint=users&vuln=auth',
                '/api/rest_api.php?endpoint=products&vuln=auth',
                '/api/rest_api.php?endpoint=admin&vuln=auth'
            ],
            'methods' => ['GET', 'POST', 'PUT', 'DELETE'],
            'authentication' => 'Use api_key parameter or X-API-Key header'
        ];
}

echo json_encode($response, JSON_PRETTY_PRINT);
?>
<!DOCTYPE html>
<html>
<head>
    <title>REST API Lab - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container">
        <h1>🔗 REST API Lab</h1>
        <a href="../index.php">← Back to API Security Labs</a>

        <div class="vuln-type">
            <h3>Vulnerability Type: <?= ucfirst($vuln) ?> REST API</h3>
            <p>RESTful API security issues and common misconfigurations</p>
        </div>

        <div>
            <a href="?vuln=none">No Auth</a> |
            <a href="?vuln=weak">Weak Auth</a> |
            <a href="?vuln=bypass">Auth Bypass</a>
        </div>

        <div class="endpoint-list">
            <h4>API Endpoints:</h4>
            <ul>
                <li><strong>Users:</strong> <a href="?endpoint=users&vuln=<?= $vuln ?>">/users</a></li>
                <li><strong>Users (specific):</strong> <a href="?endpoint=users&vuln=<?= $vuln ?>&id=1">/users?id=1</a></li>
                <li><strong>Products:</strong> <a href="?endpoint=products&vuln=<?= $vuln ?>">/products</a></li>
                <li><strong>Admin:</strong> <a href="?endpoint=admin&vuln=<?= $vuln ?>">/admin</a></li>
            </ul>

            <h4>With Authentication:</h4>
            <ul>
                <li><a href="?endpoint=users&vuln=<?= $vuln ?>&api_key=secret123">Users with API Key</a></li>
                <li><a href="?endpoint=admin&vuln=<?= $vuln ?>&user_id=admin">Admin with user_id</a></li>
            </ul>
        </div>

        <?php if (!empty($_GET['endpoint'])): ?>
            <div class="result">
                <strong>API Response for <?= $_GET['endpoint'] ?>:</strong><br>
                <pre><?= htmlspecialchars(json_encode($response, JSON_PRETTY_PRINT)) ?></pre>
            </div>
        <?php endif; ?>

        <div class="vuln-type">
            <h4>REST API Vulnerabilities:</h4>
            <ul>
                <li><strong>Broken Authentication:</strong> Weak API keys, no rate limiting</li>
                <li><strong>IDOR:</strong> Insecure Direct Object Reference</li>
                <li><strong>Mass Assignment:</strong> Setting unauthorized properties</li>
                <li><strong>Verb Tampering:</strong> Using GET instead of POST/PUT</li>
                <li><strong>Information Disclosure:</strong> Detailed error messages</li>
                <li><strong>Missing Rate Limiting:</strong> DoS and brute force attacks</li>
            </ul>

            <h4>Testing Commands (curl):</h4>
            <textarea style="width: 100%; height: 200px; font-family: monospace;">
# No Authentication
curl "http://dvps.com/api-security/lab/rest_api.php?endpoint=users&vuln=none"

# Weak Authentication
curl "http://dvps.com/api-security/lab/rest_api.php?endpoint=users&vuln=weak&api_key=secret123"

# IDOR Attack
curl "http://dvps.com/api-security/lab/rest_api.php?endpoint=users&vuln=weak&id=2&api_key=userkey456"

# Auth Bypass
curl "http://dvps.com/api-security/lab/rest_api.php?endpoint=admin&vuln=bypass&user_id=admin"

# Mass Assignment (if POST available)
curl -X POST "http://dvps.com/api-security/lab/rest_api.php" \
  -d "endpoint=users&username=attacker&role=admin"

# Verb Tampering
curl -X GET "http://dvps.com/api-security/lab/rest_api.php?endpoint=admin"
# Instead of POST/PUT

# Information Disclosure
curl "http://dvps.com/api-security/lab/rest_api.php?endpoint=nonexistent"
            </textarea>
        </div>
    </div>
</body>
</html>
