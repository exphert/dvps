<?php
$labs = [
    'dom_xss' => [
        'name' => 'DOM XSS',
        'description' => 'Client-side XSS via DOM manipulation',
        'difficulty' => 'Intermediate',
        'vuln_param' => 'input'
    ],
    'postmessage' => [
        'name' => 'PostMessage',
        'description' => 'Cross-origin communication vulnerabilities',
        'difficulty' => 'Advanced',
        'vuln_param' => 'message'
    ],
    'client_storage' => [
        'name' => 'Client Storage',
        'description' => 'LocalStorage/SessionStorage exposure',
        'difficulty' => 'Beginner',
        'vuln_param' => 'data'
    ],
    'cors' => [
        'name' => 'CORS Misconfiguration',
        'description' => 'Cross-Origin Resource Sharing issues',
        'difficulty' => 'Intermediate',
        'vuln_param' => 'origin'
    ]
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Client-Side Attacks - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container">
        <h1>🌐 Client-Side Attacks</h1>
        <p>Practice client-side JavaScript and browser-based vulnerabilities</p>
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
