<?php
$labs = [
    'upload_bypass' => [
        'name' => 'Upload Bypass',
        'description' => 'Bypass file upload security controls',
        'difficulty' => 'Expert',
        'vuln_param' => 'file',
        'security' => 'Extension filter, MIME check, Content verification'
    ],
    'xss_bypass' => [
        'name' => 'XSS Filter Bypass',
        'description' => 'Bypass WAF and input filters for XSS',
        'difficulty' => 'Expert',
        'vuln_param' => 'input',
        'security' => 'HTML encoding, keyword blocking, script detection'
    ],
    'sqli_bypass' => [
        'name' => 'SQLi WAF Bypass',
        'description' => 'Bypass Web Application Firewalls for SQL injection',
        'difficulty' => 'Expert',
        'vuln_param' => 'id',
        'security' => 'Keyword filtering, signature detection, input sanitization'
    ],
    'ssrf_bypass' => [
        'name' => 'SSRF Filter Bypass',
        'description' => 'Bypass SSRF protection mechanisms',
        'difficulty' => 'Expert',
        'vuln_param' => 'url',
        'security' => 'Domain whitelist/blacklist, IP filtering, URL parsing'
    ],
    'traversal_bypass' => [
        'name' => 'Path Traversal Bypass',
        'description' => 'Bypass directory traversal protections',
        'difficulty' => 'Expert',
        'vuln_param' => 'file',
        'security' => 'Path normalization, character filtering, base directory restriction'
    ],
    'command_bypass' => [
        'name' => 'Command Injection Bypass',
        'description' => 'Bypass command injection filters',
        'difficulty' => 'Expert',
        'vuln_param' => 'cmd',
        'security' => 'Character blacklisting, command whitelisting, input validation'
    ]
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Protected Labs - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container">
        <h1>🛡️ Protected Labs</h1>
        <p>Advanced WAF bypass and security control evasion techniques</p>
        <a href="../index.php">← Back to Dashboard</a>

        <div class="grid">
            <?php foreach ($labs as $file => $lab): ?>
            <div class="card">
                <h3><?= $lab['name'] ?></h3>
                <p><?= $lab['description'] ?></p>
                <div class="security">
                    <strong>Security Controls:</strong> <?= $lab['security'] ?>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; margin-top: 10px;">
                    <span class="badge">Param: <?= $lab['vuln_param'] ?></span>
                    <span class="difficulty-expert"><?= $lab['difficulty'] ?></span>
                </div>
                <a href="lab/<?= $file ?>.php" class="btn">Start Challenge</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
