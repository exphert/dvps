<?php
$labs = [
    'sqli' => [
        'name' => 'SQL Injection',
        'description' => 'Union-based, Error-based, Blind SQLi',
        'difficulty' => 'Beginner',
        'vuln_param' => 'id'
    ],
    'xss' => [
        'name' => 'Cross-Site Scripting',
        'description' => 'Reflected, Stored, DOM XSS',
        'difficulty' => 'Beginner',
        'vuln_param' => 'search'
    ],
    'command' => [
        'name' => 'Command Injection',
        'description' => 'OS command execution via user input',
        'difficulty' => 'Beginner',
        'vuln_param' => 'cmd'
    ],
    'xxe' => [
        'name' => 'XXE Injection',
        'description' => 'XML External Entity attacks',
        'difficulty' => 'Intermediate',
        'vuln_param' => 'xml'
    ],
    'ssti' => [
        'name' => 'Server-Side Template Injection',
        'description' => 'Template engine code execution',
        'difficulty' => 'Advanced',
        'vuln_param' => 'template'
    ],
    'deserialization' => [
        'name' => 'Insecure Deserialization',
        'description' => 'PHP object injection attacks',
        'difficulty' => 'Advanced',
        'vuln_param' => 'data'
    ]
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Injection Attacks - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <div class="container">
        <h1>💉 Injection Attacks</h1>
        <p>Practice various injection-based vulnerabilities</p>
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
