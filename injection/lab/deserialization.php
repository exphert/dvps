<?php
// DVPS - Deserialization Lab
class User {
    public $username;
    public $isAdmin = false;

    public function __destruct() {
        if ($this->isAdmin) {
            echo "<div style='background:red;color:white;padding:10px;'>ADMIN ACCESS GRANTED! User: {$this->username}</div>";
        }
    }
}

$vuln = $_GET['vuln'] ?? 'basic';
$data = $_GET['data'] ?? '';

$output = '';
if ($data) {
    switch($vuln) {
        case 'basic':
            // Unsafe deserialization
            $obj = unserialize($data);
            $output = "Object deserialized: " . get_class($obj);
            break;

        case 'filtered':
            // With basic filter
            if (strpos($data, 'isAdmin') !== false) {
                $output = "Admin objects not allowed!";
            } else {
                $obj = unserialize($data);
                $output = "Object deserialized: " . get_class($obj);
            }
            break;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Deserialization Lab - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container">
        <h1>🔄 Deserialization Lab</h1>
        <a href="../index.php">← Back to Injection Labs</a>

        <div class="vuln-type">
            <h3>Vulnerability Type: <?= ucfirst($vuln) ?> Deserialization</h3>
            <p>Try these payloads:</p>
            <ul>
                <li><strong>Basic:</strong> O:4:"User":2:{s:8:"username";s:5:"admin";s:7:"isAdmin";b:1;}</li>
                <li><strong>PHP Object:</strong> O:8:"stdClass":1:{s:3:"cmd";s:10:"whoami";}</li>
            </ul>
        </div>

        <div>
            <a href="?vuln=basic">Basic</a> |
            <a href="?vuln=filtered">With Filter</a>
        </div>

        <form method="GET">
            <input type="hidden" name="vuln" value="<?= $vuln ?>">
            Serialized Data: <input type="text" name="data" value="<?= htmlspecialchars($data) ?>" style="width: 100%;">
            <button type="submit">Deserialize</button>
        </form>

        <?php if ($output): ?>
            <div class="result">
                <strong>Result:</strong><br>
                <?= $output ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
