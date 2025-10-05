<?php
// Check if accessed directly - simulate 403
if (!isset($_GET['role']) || $_GET['role'] !== 'admin') {
    header('HTTP/1.1 403 Forbidden');
    die('
    <!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 2.0//EN">
    <html>
    <head>
        <title>403 Forbidden</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                text-align: center;
                padding: 50px;
                background: #1a1a1a;
                color: white;
            }
            .error-box {
                background: #2a2a2a;
                padding: 30px;
                border-radius: 10px;
                border-left: 5px solid #ff4444;
                max-width: 600px;
                margin: 0 auto;
            }
        </style>
    </head>
    <body>
        <div class="error-box">
            <h1>403 Forbidden</h1>
            <p>You don\'t have permission to access this resource on this server.</p>
            <hr>
            <p><em>Apache/2.4.41 (Ubuntu) Server at localhost Port 80</em></p>
        </div>
    </body>
    </html>
    ');
}

$labs = [
    'backup-files' => [
        'name' => 'Backup Files Discovery',
        'description' => 'Find and access backup files that shouldn\'t be publicly accessible',
        'difficulty' => 'Beginner',
        'target' => '/backups/'
    ],
    'directory-listing' => [
        'name' => 'Directory Listing Bypass',
        'description' => 'Bypass directory listing restrictions to discover hidden files',
        'difficulty' => 'Intermediate',
        'target' => '/protected-backups/'
    ],
    'admin-panel' => [
        'name' => 'Admin Panel Discovery',
        'description' => 'Discover hidden admin panels and control interfaces',
        'difficulty' => 'Advanced',
        'target' => '/admin/'
    ],
    'api-endpoints' => [
        'name' => 'API Endpoint Discovery',
        'description' => 'Find hidden API endpoints and undocumented interfaces',
        'difficulty' => 'Expert',
        'target' => '/api/v1/'
    ]
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Unknown 403 - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container">
        <h1>🚫 Unknown 403</h1>
        <p>Advanced 403 Forbidden bypass techniques and directory discovery</p>
        <a href="../index.php">← Back to Dashboard</a>

        <div class="vuln-type">
            <h3>🔓 Access Granted - You bypassed the 403!</h3>
            <p>This category teaches advanced techniques to bypass 403 Forbidden errors and discover hidden resources.</p>
        </div>

        <div class="grid">
            <?php foreach ($labs as $file => $lab): ?>
            <div class="card">
                <h3><?= $lab['name'] ?></h3>
                <p><?= $lab['description'] ?></p>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px;">
                    <span class="badge">Target: <?= $lab['target'] ?></span>
                    <span class="difficulty-<?= strtolower($lab['difficulty']) ?>"><?= $lab['difficulty'] ?></span>
                </div>
                <a href="lab/<?= $file ?>.php" class="btn" style="margin-top: 15px;">Start Challenge</a>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="vuln-type">
            <h4>🎯 403 Bypass Techniques Overview:</h4>
            <div class="bypass-list">
                <ul>
                    <li><strong>HTTP Methods:</strong> Try OPTIONS, HEAD, POST instead of GET</li>
                    <li><strong>URL Encoding:</strong> Use URL encoding and case variation</li>
                    <li><strong>Path Traversal:</strong> ../, ..\, URL encoded paths</li>
                    <li><strong>HTTP Headers:</strong> X-Forwarded-For, X-Originating-IP, X-Remote-IP</li>
                    <li><strong>Parameter Pollution:</strong> Add parameters like ?debug=true</li>
                    <li><strong>User-Agent Spoofing:</strong> Pretend to be Googlebot or other crawlers</li>
                    <li><strong>Extension Tricks:</strong> Add trailing slashes, dots, spaces</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
