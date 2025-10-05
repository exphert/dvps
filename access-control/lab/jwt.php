<?php
// DVPS - JWT Lab
session_start();
$vuln = $_GET['vuln'] ?? 'basic';

// Simple JWT implementation (for educational purposes)
function base64url_encode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function create_jwt($payload, $secret = 'secret') {
    $header = ['alg' => 'HS256', 'typ' => 'JWT'];
    $encoded_header = base64url_encode(json_encode($header));
    $encoded_payload = base64url_encode(json_encode($payload));
    $signature = base64url_encode(hash_hmac('sha256', "$encoded_header.$encoded_payload", $secret, true));
    return "$encoded_header.$encoded_payload.$signature";
}

function verify_jwt($jwt, $secret = 'secret') {
    $parts = explode('.', $jwt);
    if (count($parts) !== 3) return false;

    $signature = base64url_encode(hash_hmac('sha256', "$parts[0].$parts[1]", $secret, true));
    return $signature === $parts[2];
}

$message = '';
$jwt_token = '';

if ($_POST) {
    $username = $_POST['username'];

    switch($vuln) {
        case 'basic':
            $payload = ['user' => $username, 'role' => 'user', 'exp' => time() + 3600];
            $jwt_token = create_jwt($payload);
            $message = "JWT Token created!";
            break;

        case 'none':
            // "none" algorithm vulnerability
            $header = base64url_encode(json_encode(['alg' => 'none', 'typ' => 'JWT']));
            $payload = base64url_encode(json_encode(['user' => $username, 'role' => 'admin', 'exp' => time() + 3600]));
            $jwt_token = "$header.$payload.";
            $message = "JWT Token with 'none' algorithm created!";
            break;

        case 'weak':
            // Weak secret
            $payload = ['user' => $username, 'role' => 'user', 'exp' => time() + 3600];
            $jwt_token = create_jwt($payload, 'weaksecret');
            $message = "JWT Token with weak secret created!";
            break;
    }
}

// Verify JWT if provided
if (isset($_GET['token'])) {
    $token = $_GET['token'];
    if (verify_jwt($token)) {
        $payload = json_decode(base64_decode(explode('.', $token)[1]), true);
        $message = "Valid JWT! User: {$payload['user']}, Role: {$payload['role']}";
    } else {
        $message = "Invalid JWT token!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>JWT Lab - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container">
        <h1>🎫 JWT Lab</h1>
        <a href="../index.php">← Back to Access Control Labs</a>

        <div class="vuln-type">
            <h3>Vulnerability Type: <?= ucfirst($vuln) ?> JWT</h3>
            <p>Try these attacks:</p>
            <ul>
                <li><strong>Algorithm "none":</strong> Remove signature and set alg to "none"</li>
                <li><strong>Weak Secret:</strong> Crack with common secrets (secret, password, 123456)</li>
                <li><strong>Key Confusion:</strong> Use HS256 with public key as secret</li>
                <li><strong>Header Injection:</strong> Modify jku or kid headers</li>
            </ul>
        </div>

        <div>
            <a href="?vuln=basic">Basic JWT</a> |
            <a href="?vuln=none">None Algorithm</a> |
            <a href="?vuln=weak">Weak Secret</a>
        </div>

        <form method="POST">
            <input type="hidden" name="vuln" value="<?= $vuln ?>">
            Username: <input type="text" name="username" value="admin">
            <button type="submit">Generate JWT</button>
        </form>

        <?php if ($message): ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?>

        <?php if ($jwt_token): ?>
            <div class="token">
                <strong>JWT Token:</strong><br>
                <?= $jwt_token ?>
            </div>

            <form method="GET">
                <input type="hidden" name="vuln" value="<?= $vuln ?>">
                <input type="hidden" name="token" value="<?= $jwt_token ?>">
                <button type="submit">Verify This Token</button>
            </form>
        <?php endif; ?>

        <div class="vuln-type">
            <h4>Verify Custom JWT:</h4>
            <form method="GET">
                <input type="hidden" name="vuln" value="<?= $vuln ?>">
                <input type="text" name="token" placeholder="Paste JWT token here" style="width: 100%;">
                <button type="submit">Verify Token</button>
            </form>
        </div>
    </div>
</body>
</html>
