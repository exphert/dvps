<?php
// DVPS - SSTI Lab
$vuln = $_GET['vuln'] ?? 'basic';
$template = $_GET['template'] ?? 'Hello {{name}}';
$name = $_GET['name'] ?? 'World';

$output = '';
if ($template) {
    switch($vuln) {
        case 'basic':
            // Basic template injection
            $output = str_replace('{{name}}', $name, $template);
            break;

        case 'twig':
            // Simulated Twig-like injection
            if (preg_match('/{{.*}}/', $template)) {
                preg_match('/{{(.*)}}/', $template, $output_array);
                try {
                    $output = "Template execution: " . eval('return ' . $output_array[1] . ';');
                } catch (\Throwable $th) {
                    $output = str_replace('{{name}}', $name, $template);
                }
            } else {
                $output = $template;
            }
            break;

        case 'code':
            // Direct code execution
            $output = eval('return "' . $template . '";');
            break;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>SSTI Lab - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container">
        <h1>🔧 SSTI Lab</h1>
        <a href="../index.php">← Back to Injection Labs</a>

        <div class="vuln-type">
            <h3>Vulnerability Type: <?= ucfirst($vuln) ?> SSTI</h3>
            <p>Try these payloads:</p>
            <ul>
                <li><strong>Basic:</strong> {{7*7}}</li>
                <li><strong>PHP:</strong> phpversion()</li>
                <li><strong>Command:</strong> shell_exec('whoami')</li>
                <li><strong>File Read:</strong> file_get_contents('/etc/passwd')</li>
            </ul>
        </div>

        <div>
            <a href="?vuln=basic">Basic</a> |
            <a href="?vuln=twig">Twig-like</a> |
            <a href="?vuln=code">Code Execution</a>
        </div>

        <form method="GET">
            <input type="hidden" name="vuln" value="<?= $vuln ?>">
            Template: <input type="text" name="template" value="<?= htmlspecialchars($template) ?>" style="width: 100%;"><br>
            Name: <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
            <button type="submit">Render</button>
        </form>

        <?php if ($output): ?>
            <div class="result">
                <strong>Rendered Output:</strong><br>
                <?= $output ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
