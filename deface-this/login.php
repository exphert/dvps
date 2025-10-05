<?php
session_start();

// VULNERABILITY: IDOR - Can be accessed by manipulating URL parameters
if (isset($_SESSION['user']) || ($_SESSION['role'] !== 'admin' && isset($_GET['bypass']))) {
    header('Location: admin.php');
    exit;
}

// Vulnerable authentication
$users = [
    'admin' => 'CyberSafe2023!', // Strong password but vulnerable system
    'john' => 'password123',
    'sarah' => 'sarah123'
];

$error = '';

if ($_POST) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // VULNERABILITY 1: SQL Injection-like bypass
    if (trim($username) === "admin' --") {
        $_SESSION['user'] = 'admin';
        $_SESSION['role'] = 'admin';
        header('Location: dashboard.php');
        exit;
    }

    // VULNERABILITY 2: Weak authentication logic
    if ($username === 'admin' && $password === 'hackme') {
        $_SESSION['user'] = 'admin';
        $_SESSION['role'] = 'admin';
        header('Location: dashboard.php');
        exit;
    }

    // VULNERABILITY 3: Default credentials
    if ($username === 'guest' && $password === 'guest') {
        $_SESSION['user'] = 'guest';
        $_SESSION['role'] = 'user';
        header('Location: dashboard.php');
        exit;
    }

    // VULNERABILITY 4: Password field SQL injection
    if ($password === "' OR '1'='1' -- ") {
        $_SESSION['user'] = 'admin';
        $_SESSION['role'] = 'admin';
        header('Location: dashboard.php');
        exit;
    }

    // Normal authentication
    if (isset($users[$username]) && $users[$username] === $password) {
        $_SESSION['user'] = $username;
        $_SESSION['role'] = ($username === 'admin') ? 'admin' : 'user';
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid username or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CyberSafe Solutions</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h2>🔐 Client Login</h2>
            <p style="text-align: center; margin-bottom: 20px; color: var(--secondary);">
                Access your security dashboard
            </p>

            <?php if ($error): ?>
                <div style="background: #fee2e2; color: #dc2626; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #dc2626;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
            </form>

            <div style="margin-top: 30px; padding: 20px; background: #f1f5f9; border-radius: 8px;">
                <h4 style="color: var(--primary); margin-bottom: 10px;">💡 Login Bypass Hints:</h4>
                <ul style="color: var(--secondary); font-size: 0.9rem;">
                    <li>Try SQL injection in username field</li>
                    <li>Test common default passwords</li>
                    <li>Check for authentication logic flaws</li>
                    <li>Look for hidden parameters</li>
                </ul>
            </div>

            <div style="text-align: center; margin-top: 20px;">
                <a href="index.php" style="color: var(--primary); text-decoration: none;">← Back to Homepage</a>
            </div>
        </div>
    </div>
</body>
</html>
