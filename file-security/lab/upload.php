<?php
// DVPS - File Upload Lab
$vuln = $_GET['vuln'] ?? 'basic';
$message = '';

if ($_FILES['file']) {
    $upload_dir = 'uploads/';
    $filename = $_FILES['file']['name'];
    $temp_file = $_FILES['file']['tmp_name'];

    // Create uploads directory if not exists
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    switch($vuln) {
        case 'basic':
            // No validation
            move_uploaded_file($temp_file, $upload_dir . $filename);
            $message = "File uploaded successfully!";
            break;

        case 'extension':
            // Basic extension check
            $allowed = ['jpg', 'png', 'gif'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if (in_array($ext, $allowed)) {
                move_uploaded_file($temp_file, $upload_dir . $filename);
                $message = "File uploaded successfully!";
            } else {
                $message = "Invalid file type!";
            }
            break;

        case 'mime':
            // MIME type check (can be spoofed)
            $allowed_mime = ['image/jpeg', 'image/png', 'image/gif'];

            if (in_array($_FILES['file']['type'], $allowed_mime)) {
                move_uploaded_file($temp_file, $upload_dir . $filename);
                $message = "File uploaded successfully!";
            } else {
                $message = "Invalid file type!";
            }
            break;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>File Upload Lab - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container">
        <h1>📁 File Upload Lab</h1>
        <a href="../index.php">← Back to File Security Labs</a>

        <div class="vuln-type">
            <h3>Vulnerability Type: <?= ucfirst($vuln) ?> File Upload</h3>
            <p>Try these bypass techniques:</p>
            <ul>
                <li><strong>Double Extension:</strong> shell.php.jpg</li>
                <li><strong>Case Sensitivity:</strong> shell.PHP</li>
                <li><strong>Null Byte:</strong> shell.php%00.jpg</li>
                <li><strong>Polyglot Files:</strong> Valid image that's also PHP</li>
            </ul>
        </div>

        <div>
            <a href="?vuln=basic">No Validation</a> |
            <a href="?vuln=extension">Extension Check</a> |
            <a href="?vuln=mime">MIME Check</a>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="vuln" value="<?= $vuln ?>">
            Select file: <input type="file" name="file">
            <button type="submit">Upload</button>
        </form>

        <?php if ($message): ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?>

        <?php if (is_dir('uploads') && $files = scandir('uploads')): ?>
            <div class="vuln-type">
                <h4>Uploaded Files:</h4>
                <ul>
                    <?php foreach ($files as $file): ?>
                        <?php if ($file !== '.' && $file !== '..'): ?>
                            <li>
                                <a href="uploads/<?= $file ?>" target="_blank"><?= $file ?></a>
                                <?php if (pathinfo($file, PATHINFO_EXTENSION) === 'php'): ?>
                                    <span style="color: red;">(PHP File!)</span>
                                <?php endif; ?>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
