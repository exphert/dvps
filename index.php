<?php
session_start();
$categories = [
    'injection' => [
        'name' => 'Injection Attacks',
        'description' => 'SQLi, XSS, Command Injection, XXE, SSTI, Deserialization',
        'count' => 6,
        'difficulty' => 'Beginner to Advanced',
        'color' => 'difficulty-beginner'
    ],
    'file-security' => [
        'name' => 'File Security',
        'description' => 'File Upload, Path Traversal, LFI',
        'count' => 3,
        'difficulty' => 'Beginner',
        'color' => 'difficulty-beginner'
    ],
    'access-control' => [
        'name' => 'Access Control',
        'description' => 'IDOR, Authentication Bypass, JWT, CSRF',
        'count' => 4,
        'difficulty' => 'Intermediate',
        'color' => 'difficulty-intermediate'
    ],
    'client-side' => [
        'name' => 'Client-Side Attacks',
        'description' => 'DOM XSS, PostMessage, Client Storage, CORS',
        'count' => 4,
        'difficulty' => 'Intermediate',
        'color' => 'difficulty-intermediate'
    ],
    'server-security' => [
        'name' => 'Server Security',
        'description' => 'SSRF, Race Conditions, Business Logic',
        'count' => 3,
        'difficulty' => 'Advanced',
        'color' => 'difficulty-advanced'
    ],
    'api-security' => [
        'name' => 'API Security',
        'description' => 'GraphQL, REST API, Mass Assignment',
        'count' => 3,
        'difficulty' => 'Advanced',
        'color' => 'difficulty-advanced'
    ],
    'protected' => [
        'name' => 'Protected Labs',
        'description' => 'Upload Bypass, XSS Filter Bypass, SQLi WAF Bypass, SSRF Filter Bypass, Path Traversal Bypass, Command Injection Bypass',
        'count' => 6,
        'difficulty' => 'Expert',
        'color' => 'difficulty-expert'
    ],
    'unknown-403' => [
        'name' => 'Unknown 403',
        'description' => 'You can\'t access this...',
        'count' => 0,
        'difficulty' => 'Intermediate to Expert',
        'color' => 'difficulty-expert'
    ],
    'deface-this' => [
        'name' => 'Deface This!',
        'description' => 'Can you deface this web?',
        'count' => 0,
        'difficulty' => 'Intermediate to Expert',
        'color' => 'difficulty-expert'
    ]
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>DVPS - Damn Vulnerable PHP Script</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <h1 style="margin-bottom: 0 !important;">🚩 DVPS - Damn Vulnerable PHP Script</h1>
        <h2 style="margin-top: 0 !important; font-size:large !important; text-align:center;">Created by <a href="https://github.com/exphert" target="_blank" class="">@Exphert</a> (Exphr7)</h2>
        <p>Interactive web vulnerability labs for red team training</p>

        <div class="grid">
            <?php foreach ($categories as $folder => $category): ?>
            <div class="card">
                <h3><?= $category['name'] ?></h3>
                <p><?= $category['description'] ?></p>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <span class="badge"><?= $category['count'] ?> labs</span>
                    <span class="color <?= $category['color'] ?>"><?= $category['difficulty'] ?></span>
                </div>
                <a href="<?= $folder ?>/index.php" class="btn">View Labs</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
