<?php
// DVPS - SSRF Lab
$vuln = $_GET['vuln'] ?? 'basic';
$url = $_GET['url'] ?? 'http://example.com';

$response = '';
$error = '';

if ($url) {
    switch($vuln) {
        case 'basic':
            // Basic SSRF - no validation
            $response = @file_get_contents($url);
            if ($response === false) {
                $error = "Failed to fetch URL";
            }
            break;

        case 'filtered':
            // With basic filter
            if (strpos($url, 'localhost') !== false || strpos($url, '127.0.0.1') !== false) {
                $error = "Localhost access not allowed!";
            } else {
                $response = @file_get_contents($url);
                if ($response === false) {
                    $error = "Failed to fetch URL";
                }
            }
            break;

        case 'redirect':
            // Follows redirects
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            $response = curl_exec($ch);
            if (curl_error($ch)) {
                $error = curl_error($ch);
            }
            curl_close($ch);
            break;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>SSRF Lab - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container">
        <h1>🌐 SSRF Lab</h1>
        <a href="../index.php">← Back to Server Security Labs</a>

        <div class="vuln-type">
            <h3>Vulnerability Type: <?= ucfirst($vuln) ?> SSRF</h3>
            <p>Try these payloads:</p>
            <ul>
                <li><strong>Localhost:</strong> http://localhost:8080/admin</li>
                <li><strong>Cloud Metadata:</strong> http://169.254.169.254/latest/meta-data/</li>
                <li><strong>Internal Services:</strong> http://192.168.1.1/</li>
                <li><strong>Bypass Techniques:</strong> http://0177.0.0.1/, http://0.0.0.0/</li>
            </ul>
        </div>

        <div>
            <a href="?vuln=basic">Basic SSRF</a> |
            <a href="?vuln=filtered">With Filter</a> |
            <a href="?vuln=redirect">Follows Redirects</a>
        </div>

        <form method="GET">
            <input type="hidden" name="vuln" value="<?= $vuln ?>">
            URL to fetch: <input type="text" name="url" value="<?= htmlspecialchars($url) ?>" style="width: 100%;">
            <button type="submit">Fetch URL</button>
        </form>

        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($response): ?>
            <div class="result">
                <strong>Response:</strong><br>
                <pre><?= htmlspecialchars($response) ?></pre>
            </div>
        <?php endif; ?>

        <div class="vuln-type">
            <h4>SSRF Attack Targets:</h4>
            <ul>
                <li>Internal services (localhost, 127.0.0.1)</li>
                <li>Cloud metadata endpoints</li>
                <li>Database interfaces</li>
                <li>Administrative panels</li>
                <li>Internal network scanning</li>
            </ul>
        </div>
    </div>
</body>
</html>
