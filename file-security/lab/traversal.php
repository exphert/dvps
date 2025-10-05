<?php
// DVPS - Path Traversal Lab
$vuln = $_GET['vuln'] ?? 'basic';
$file = $_GET['file'] ?? 'file1.txt';

// Create some sample files
$base_dir = 'files/';
if (!is_dir($base_dir)) {
    mkdir($base_dir, 0777, true);
    file_put_contents($base_dir . 'file1.txt', 'This is file 1');
    file_put_contents($base_dir . 'file2.txt', 'This is file 2');
    file_put_contents($base_dir . 'secret.txt', 'Super secret data: DB_PASSWORD=123456');
}

$content = '';
$error = '';

switch($vuln) {
    case 'basic':
        // Basic path traversal
        $file_path = $base_dir . $file;
        if (file_exists($file_path)) {
            $content = file_get_contents($file_path);
        } else {
            $error = "File not found!";
        }
        break;

    case 'filtered':
        // With basic filter
        if (strpos($file, '..') !== false) {
            $error = "Path traversal detected!";
        } else {
            $file_path = $base_dir . $file;
            if (file_exists($file_path)) {
                $content = file_get_contents($file_path);
            } else {
                $error = "File not found!";
            }
        }
        break;

    case 'encoded':
        // URL encoded bypass
        $file = urldecode($file);
        $file_path = $base_dir . $file;
        if (file_exists($file_path)) {
            $content = file_get_contents($file_path);
        } else {
            $error = "File not found!";
        }
        break;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Path Traversal Lab - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container">
        <h1>📁 Path Traversal Lab</h1>
        <a href="../index.php">← Back to File Security Labs</a>

        <div class="vuln-type">
            <h3>Vulnerability Type: <?= ucfirst($vuln) ?> Path Traversal</h3>
            <p>Try these payloads:</p>
            <ul>
                <li><strong>Basic:</strong> ../../../../etc/passwd</li>
                <li><strong>Encoded:</strong> ..%2f..%2f..%2fetc%2fpasswd</li>
                <li><strong>Double Encoding:</strong> ..%252f..%252fetc%2fpasswd</li>
                <li><strong>Null Byte:</strong> ../../../etc/passwd%00</li>
            </ul>
        </div>

        <div>
            <a href="?vuln=basic">Basic</a> |
            <a href="?vuln=filtered">With Filter</a> |
            <a href="?vuln=encoded">URL Encoded</a>
        </div>

        <form method="GET">
            <input type="hidden" name="vuln" value="<?= $vuln ?>">
            File to read: <input type="text" name="file" value="<?= htmlspecialchars($file) ?>" style="width: 100%;">
            <button type="submit">Read File</button>
        </form>

        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($content): ?>
            <div class="result">
                <strong>File Content:</strong><br>
                <pre><?= htmlspecialchars($content) ?></pre>
            </div>
        <?php endif; ?>

        <div class="vuln-type">
            <h4>Available Files:</h4>
            <ul>
                <li>file1.txt</li>
                <li>file2.txt</li>
                <li>secret.txt</li>
                <li>Try: ../../config/database.php</li>
            </ul>
        </div>
    </div>
</body>
</html>
