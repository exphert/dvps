<?php
$labs = [
    'ssrf' => [
        'name' => 'Server-Side Request Forgery',
        'description' => 'Make requests to internal resources from the server',
        'difficulty' => 'Advanced',
        'vuln_param' => 'url'
    ],
    'race' => [
        'name' => 'Race Conditions',
        'description' => 'Time-of-check to time-of-use vulnerabilities',
        'difficulty' => 'Advanced',
        'vuln_param' => 'amount'
    ],
    'business' => [
        'name' => 'Business Logic Flaws',
        'description' => 'Application logic errors and workflow bypasses',
        'difficulty' => 'Advanced',
        'vuln_param' => 'various'
    ]
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Server Security - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container">
        <h1>🖥️ Server Security</h1>
        <p>Practice server-side vulnerabilities and logic flaws</p>
        <a href="../index.php">← Back to Dashboard</a>

        <div class="grid">
            <?php foreach ($labs as $file => $lab): ?>
            <div class="card">
                <h3><?= $lab['name'] ?></h3>
                <p><?= $lab['description'] ?></p>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <span class="badge">Param: <?= $lab['vuln_param'] ?></span>
                    <span class="difficulty-advanced"><?= $lab['difficulty'] ?></span>
                </div>
                <a href="lab/<?= $file ?>.php" class="btn">Start Lab</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
