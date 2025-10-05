<?php
// DVPS - SQL Injection Lab
$vuln = $_GET['vuln'] ?? 'union';
$id = $_GET['id'] ?? '1';

// Vulnerable database connection
$pdo = new PDO('sqlite:sqli.db');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Create table if not exists
$pdo->exec("CREATE TABLE IF NOT EXISTS users (id INTEGER PRIMARY KEY, username TEXT, password TEXT, email TEXT)");
$pdo->exec("INSERT OR IGNORE INTO users VALUES (1, 'admin', 'supersecret123', 'admin@dvps.com')");
$pdo->exec("INSERT OR IGNORE INTO users VALUES (2, 'alice', 'password123', 'alice@dvps.com')");
$pdo->exec("INSERT OR IGNORE INTO users VALUES (3, 'bob', 'bobpass', 'bob@dvps.com')");

$result = null;
$error = '';

try {
    switch($vuln) {
        case 'union':
            // Union-based SQLi
            $query = "SELECT * FROM users WHERE id = " . $id;
            $result = $pdo->query($query);
            break;

        case 'error':
            // Error-based SQLi
            $query = "SELECT * FROM users WHERE id = " . $id;
            $result = $pdo->query($query);
            break;

        case 'blind':
            // Blind SQLi
            $query = "SELECT * FROM users WHERE id = " . $id . " AND username LIKE '%a%'";
            $result = $pdo->query($query);
            break;
    }
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>SQL Injection Lab - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container">
        <h1>💉 SQL Injection Lab</h1>
        <a href="../index.php">← Back to Injection Labs</a>

        <div class="vuln-type">
            <h3>Vulnerability Type: <?= strtoupper($vuln) ?>-based SQL Injection</h3>
            <p>Try these payloads:</p>
            <ul>
                <li><strong>Union:</strong> 1 UNION SELECT 1,2,3,4</li>
                <li><strong>Error:</strong> 1 AND 1=CAST((SELECT version()) AS INTEGER)--</li>
                <li><strong>Blind:</strong> 1 AND (SELECT SUBSTR(password,1,1) FROM users WHERE username='admin')='s'</li>
            </ul>
        </div>

        <form method="GET">
            <input type="hidden" name="vuln" value="<?= $vuln ?>">
            User ID: <input type="text" name="id" value="<?= htmlspecialchars($id) ?>">
            <button type="submit">Query</button>
        </form>

        <div class="user-input">
            <strong>Executed Query:</strong><br>
            <?= "SELECT * FROM users WHERE id = " . htmlspecialchars($id) ?>
        </div>

        <?php if ($error): ?>
            <div class="error">
                <strong>Error:</strong> <?= $error ?>
            </div>
        <?php endif; ?>

        <?php if ($result): ?>
            <div class="result">
                <strong>Results:</strong><br>
                <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
                    ID: <?= $row['id'] ?><br>
                    Username: <?= $row['username'] ?><br>
                    Password: <?= $row['password'] ?><br>
                    Email: <?= $row['email'] ?><br>
                    <hr>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
