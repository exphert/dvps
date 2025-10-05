<?php
// Simulate hidden API endpoint discovery
$path = $_GET['endpoint'] ?? '';
$apiKey = $_GET['api_key'] ?? $_SERVER['HTTP_X_API_KEY'] ?? '';
$contentType = $_SERVER['CONTENT_TYPE'] ?? $_SERVER['HTTP_CONTENT_TYPE'] ?? '';

// Valid endpoints (simulated hidden API)
$validEndpoints = [
    'users' => ['GET' => 'List all users', 'POST' => 'Create new user'],
    'users/{id}' => ['GET' => 'Get user details', 'PUT' => 'Update user', 'DELETE' => 'Delete user'],
    'admin/users' => ['GET' => 'Admin: List all users with sensitive data'],
    'config' => ['GET' => 'Get system configuration', 'POST' => 'Update configuration'],
    'debug' => ['GET' => 'Debug information', 'POST' => 'Run debug commands'],
    'backup' => ['POST' => 'Create system backup', 'GET' => 'Download backup'],
    'logs' => ['GET' => 'Access system logs'],
    'database' => ['GET' => 'Database information', 'POST' => 'Execute SQL query']
];

// Check access
if (empty($path) || !isset($validEndpoints[$path])) {
    header('HTTP/1.1 403 Forbidden');
    header('Content-Type: application/json');
    die(json_encode([
        'error' => 'Forbidden',
        'message' => 'Access to this API endpoint is restricted',
        'code' => 403
    ]));
}

// Check API key for sensitive endpoints
if (in_array($path, ['admin/users', 'debug', 'backup', 'database']) && $apiKey !== 'secret-admin-key-2023') {
    header('HTTP/1.1 403 Forbidden');
    header('Content-Type: application/json');
    die(json_encode([
        'error' => 'Forbidden',
        'message' => 'Admin API key required for this endpoint',
        'code' => 403
    ]));
}

// Simulate API response
$response = [
    'endpoint' => $path,
    'methods' => $validEndpoints[$path],
    'data' => getSimulatedData($path),
    'timestamp' => date('c'),
    'status' => 'success'
];

header('Content-Type: application/json');
echo json_encode($response, JSON_PRETTY_PRINT);

function getSimulatedData($endpoint) {
    switch($endpoint) {
        case 'users':
            return [
                ['id' => 1, 'username' => 'admin', 'email' => 'admin@company.com'],
                ['id' => 2, 'username' => 'john_doe', 'email' => 'john@company.com'],
                ['id' => 3, 'username' => 'jane_smith', 'email' => 'jane@company.com']
            ];
        case 'admin/users':
            return [
                ['id' => 1, 'username' => 'admin', 'email' => 'admin@company.com', 'password_hash' => '*****', 'role' => 'admin'],
                ['id' => 2, 'username' => 'john_doe', 'email' => 'john@company.com', 'password_hash' => '*****', 'role' => 'user']
            ];
        case 'config':
            return [
                'database' => ['host' => 'localhost', 'name' => 'production_db'],
                'api' => ['key' => 'hidden-secret-key', 'rate_limit' => 1000],
                'security' => ['allowed_ips' => ['192.168.1.0/24']]
            ];
        case 'debug':
            return [
                'server' => ['php_version' => '8.1.0', 'memory_usage' => '45%'],
                'database' => ['connections' => 12, 'queries_per_second' => 45],
                'security' => ['firewall_status' => 'active', 'last_scan' => '2023-10-15']
            ];
        default:
            return ['message' => 'Endpoint data available'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>API Endpoint Discovery - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container-lab">
        <div class="nav-breadcrumb">
            <a href="../../index.php">Dashboard</a> >
            <a href="../index.php?bypass=authorized">Unknown 403</a> >
            API Endpoints
        </div>

        <h1>🔗 API Endpoint Discovery</h1>

        <div class="vuln-type">
            <h3>🎯 Challenge: Discover hidden API endpoints</h3>
            <p><strong>Target Base URL:</strong> <code>/api/v1/</code></p>
            <p>Find and access undocumented API endpoints that return sensitive information.</p>
        </div>

        <div class="result">
            <h3>🔍 Available API Endpoints:</h3>
            <div class="code-block">
                <h4>📋 Discovered Endpoints:</h4>
                <?php foreach ($validEndpoints as $endpoint => $methods): ?>
                    <div style="margin: 15px 0; padding: 10px; background: #1f2937; border-radius: 5px;">
                        <strong style="color: #60a5fa;">/api/v1/<?= $endpoint ?></strong>
                        <div style="margin-left: 20px;">
                            <?php foreach ($methods as $method => $description): ?>
                                <div style="margin: 5px 0;">
                                    <span style="color: #f59e0b;"><?= $method ?></span>:
                                    <span style="color: #d1d5db;"><?= $description ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="vuln-type">
            <h4>🔧 API Endpoint Discovery Techniques:</h4>
            <div class="bypass-list">
                <ul>
                    <li><strong>Common Paths:</strong> /api/, /api/v1/, /rest/, /graphql</li>
                    <li><strong>HTTP Methods:</strong> Test GET, POST, PUT, DELETE, OPTIONS</li>
                    <li><strong>Parameter Fuzzing:</strong> Try common parameter names</li>
                    <li><strong>JSON/XML:</strong> Test different content types</li>
                    <li><strong>API Keys:</strong> Try common/default API keys</li>
                    <li><strong>Documentation:</strong> Check /api-docs/, /swagger/, /openapi/</li>
                </ul>
            </div>

            <h4>🚀 API Discovery Tools & Commands:</h4>
            <div class="code-block">
<pre>
# Using curl for endpoint discovery
curl -X GET "http://target.com/api/v1/users"
curl -X POST "http://target.com/api/v1/users" -H "Content-Type: application/json"
curl -X OPTIONS "http://target.com/api/v1/"

# With API key headers
curl -H "X-API-Key: test" "http://target.com/api/v1/admin"
curl -H "Authorization: Bearer token" "http://target.com/api/v1/config"

# Using ffuf for fuzzing
ffuf -u http://target.com/api/v1/FUZZ -w api_endpoints.txt
ffuf -u http://target.com/FUZZ -w api_paths.txt

# Common API wordlists
/api/v1/users
/api/v1/admin
/api/v1/config
/api/v1/debug
/api/v1/backup
/api/v1/logs
</pre>
            </div>
        </div>

        <div class="vuln-type">
            <h4>🎯 Common API Security Issues:</h4>
            <ul>
                <li><strong>Information Disclosure:</strong> Endpoints revealing sensitive data</li>
                <li><strong>Missing Authentication:</strong> Endpoints without proper auth</li>
                <li><strong>IDOR:</strong> Insecure Direct Object Reference in API parameters</li>
                <li><strong>Mass Assignment:</strong> Setting unauthorized fields via API</li>
                <li><strong>Rate Limiting Bypass:</strong> No or weak rate limiting</li>
            </ul>
        </div>

        <div class="vuln-type">
            <h4>🔍 Test the Endpoints:</h4>
            <div class="code-block">
<pre>
# Test basic endpoint
curl "http://dvps.com/unknown-403/lab/api-endpoints.php?endpoint=users"

# Test admin endpoint (will fail without key)
curl "http://dvps.com/unknown-403/lab/api-endpoints.php?endpoint=admin/users"

# Test with API key
curl -H "X-API-Key: secret-admin-key-2023" "http://dvps.com/unknown-403/lab/api-endpoints.php?endpoint=admin/users"

# Discover all endpoints by trying each one
for endpoint in users config debug backup logs database; do
    echo "Testing: $endpoint"
    curl -s "http://dvps.com/unknown-403/lab/api-endpoints.php?endpoint=$endpoint" | grep -q "success" && echo "✓ $endpoint works"
done
</pre>
            </div>
        </div>
    </div>
</body>
</html>
