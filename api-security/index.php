<?php
$labs = [
    'graphql' => [
        'name' => 'GraphQL',
        'description' => 'GraphQL endpoint vulnerabilities',
        'difficulty' => 'Advanced',
        'vuln_param' => 'query'
    ],
    'rest_api' => [
        'name' => 'REST API',
        'description' => 'RESTful API security issues',
        'difficulty' => 'Intermediate',
        'vuln_param' => 'endpoint'
    ],
    'mass_assignment' => [
        'name' => 'Mass Assignment',
        'description' => 'Object property injection attacks',
        'difficulty' => 'Intermediate',
        'vuln_param' => 'properties'
    ]
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>API Security - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container">
        <h1>🔗 API Security</h1>
        <p>Practice API-specific vulnerabilities and testing techniques</p>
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
