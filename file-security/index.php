<?php
$labs = [
    'upload' => [
        'name' => 'File Upload Vulnerabilities',
        'description' => 'Malicious file upload and execution',
        'difficulty' => 'Beginner',
        'vuln_param' => 'file'
    ],
    'traversal' => [
        'name' => 'Path Traversal',
        'description' => 'Directory traversal and file disclosure',
        'difficulty' => 'Beginner',
        'vuln_param' => 'file'
    ],
    'lfi' => [
        'name' => 'Local File Inclusion',
        'description' => 'Include and execute local files',
        'difficulty' => 'Intermediate',
        'vuln_param' => 'page'
    ]
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>File Security - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container">
        <h1>📁 File Security</h1>
        <p>Practice file-related vulnerabilities and attacks</p>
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
