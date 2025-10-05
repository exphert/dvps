<?php
// DVPS - Authentication Bypass Lab
session_start();
$vuln = $_GET['vuln'] ?? 'basic';

// Simulated user database
$users = [
    'admin' => 'admin123',
    'user' => 'password123'
];

$message = '';
if ($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    switch($vuln) {
        case 'basic':
            // Basic SQL injection in auth
            if ($username === "admin' -- ") {
                $_SESSION['user'] = 'admin';
                $message = "Logged in as admin!";
            } elseif (isset($users[$username]) && $users[$username] === $password) {
                $_SESSION['user'] = $username;
                $message = "Logged in as $username";
            } else {
                $message = "Invalid credentials!";
            }
            break;

        case 'weak':
            // Weak password policy
            if ($password === '123456' || $password === 'password') {
                $_SESSION['user'] = $username;
                $message = "Logged in with weak password!";
            } else {
                $message = "Invalid credentials!";
            }
            break;

        case 'cookie':
            // Cookie manipulation
            if ($username === 'admin' && $password === 'hackthecookie') {
                setcookie('admin', 'true', time() + 3600);
                $message = "Admin cookie set!";
            }
            break;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Auth Bypass Lab - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container">
        <h1>🔑 Authentication Bypass Lab</h1>
        <a href="../index.php">← Back to Access Control Labs</a>

        <div class="vuln-type">
            <h3>Vulnerability Type: <?= ucfirst($vuln) ?> Auth Bypass</h3>
            <p>Try these techniques:</p>
            <ul>
                <li><strong>SQLi:</strong> admin' -- </li>
                <li><strong>Weak Passwords:</strong> 123456, password, admin</li>
                <li><strong>Cookie Manipulation:</strong> Set admin cookie to true</li>
                <li><strong>Parameter Pollution:</strong> user=admin&user=user</li>
            </ul>
        </div>

        <div>
            <a href="?vuln=basic">SQL Injection</a> |
            <a href="?vuln=weak">Weak Passwords</a> |
            <a href="?vuln=cookie">Cookie Manipulation</a>
        </div>

        <form method="POST">
            <input type="hidden" name="vuln" value="<?= $vuln ?>">
            Username: <input type="text" name="username"><br>
            Password: <input type="password" name="password"><br>
            <button type="submit">Login</button>
        </form>

        <?php if ($message): ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['user'])): ?>
            <div class="vuln-type">
                <h4>Logged in as: <?= $_SESSION['user'] ?></h4>
                <?php if ($_SESSION['user'] === 'admin'): ?>
                    <p><strong>Admin Panel:</strong> <a href="#">Manage Users</a> | <a href="#">System Settings</a></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
