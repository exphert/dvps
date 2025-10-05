<?php
$labs = [
    'idor' => [
        'name' => 'Insecure Direct Object Reference',
        'description' => 'Access control flaws allowing unauthorized data access',
        'difficulty' => 'Intermediate',
        'vuln_param' => 'user_id'
    ],
    'auth_bypass' => [
        'name' => 'Authentication Bypass',
        'description' => 'Bypass login mechanisms and access controls',
        'difficulty' => 'Intermediate',
        'vuln_param' => 'username'
    ],
    'jwt' => [
        'name' => 'JWT Vulnerabilities',
        'description' => 'JSON Web Token manipulation and attacks',
        'difficulty' => 'Advanced',
        'vuln_param' => 'token'
    ],
    'csrf' => [
        'name' => 'Cross-Site Request Forgery',
        'description' => 'Execute unauthorized actions on behalf of users',
        'difficulty' => 'Intermediate',
        'vuln_param' => 'amount'
    ]
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Access Control - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container">
        <h1>🔐 Access Control</h1>
        <p>Practice authentication and authorization vulnerabilities</p>
        <a href="../index.php">← Back to Dashboard</a>

        <div class="grid">
            <?php foreach ($labs as $file => $lab): ?>
            <div class="card">
                <h3><?= $lab['name'] ?></h3>
                <p><?= $lab['description'] ?></p>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <span class="badge">Param: <?= $lab['vuln_param'] ?></span>
                    <span class="difficulty-<?= strtolower($lab['difficulty']) ?>"><?= $lab['difficulty'] ?></span>
                </div>
                <a href="lab/<?= $file ?>.php" class="btn">Start Lab</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
