<?php
session_start();

// VULNERABILITY: IDOR - Can be accessed by manipulating URL parameters
if (!isset($_SESSION['user']) || ($_SESSION['role'] !== 'admin' && !isset($_GET['bypass']))) {
    header('Location: login.php');
    exit;
}

$section = $_GET['section'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - CyberSafe Solutions</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="admin-panel">
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <img src="assets/images/logo.webp" alt="CyberSafe Logo" style="height: 40px;">
                <span>CyberSafe Solutions</span>
            </div>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="dashboard.php">Dashboard</a>
                <a href="upload.php">Upload</a>
                <a href="admin.php" style="color: var(--accent);">Admin Panel</a>
                <a href="dashboard.php?logout=1" style="color: var(--danger);">Logout</a>
            </div>
        </div>
    </nav>

    <div class="admin-header">
        <div class="container">
            <h1>🔧 Administrator Control Panel</h1>
            <p>Full system access and configuration</p>
        </div>
    </div>

    <div class="admin-content">
        <div class="container">
            <!-- Admin Navigation -->
            <div style="display: flex; gap: 10px; margin-bottom: 30px; flex-wrap: wrap;">
                <a href="admin.php?section=dashboard" class="btn <?= $section === 'dashboard' ? 'btn-primary' : 'btn-outline' ?>">Dashboard</a>
                <a href="admin.php?section=users" class="btn <?= $section === 'users' ? 'btn-primary' : 'btn-outline' ?>">User Management</a>
                <a href="admin.php?section=config" class="btn <?= $section === 'config' ? 'btn-primary' : 'btn-outline' ?>">System Config</a>
                <a href="admin.php?section=reports" class="btn <?= $section === 'reports' ? 'btn-primary' : 'btn-outline' ?>">Security Reports</a>
                <a href="admin.php?section=defense" class="btn <?= $section === 'defense' ? 'btn-primary' : 'btn-outline' ?>">Defense Systems</a>
            </div>

            <!-- Admin Sections -->
            <?php if ($section === 'dashboard'): ?>
                <div class="admin-grid">
                    <div class="admin-card">
                        <h4>👥 Users</h4>
                        <p>Total: 154</p>
                        <p>Active: 142</p>
                    </div>
                    <div class="admin-card">
                        <h4>🛡️ Security</h4>
                        <p>Threats Blocked: 1,234</p>
                        <p>Last Scan: Today</p>
                    </div>
                    <div class="admin-card">
                        <h4>⚙️ System</h4>
                        <p>Uptime: 99.9%</p>
                        <p>Load: 45%</p>
                    </div>
                </div>

                <div class="dashboard-card" style="background: rgba(255,255,255,0.1); color: white;">
                    <h3>🎯 Website Defacement Control</h3>
                    <p>This is the final objective! From here you can:</p>
                    <ul>
                        <li>Upload a webshell through the upload page</li>
                        <li>Execute commands on the server</li>
                        <li>Deface the main homepage</li>
                    </ul>

                    <div style="margin-top: 20px;">
                        <a href="upload.php" class="btn btn-warning">Go to Upload Page</a>
                        <a href="index.php" class="btn btn-secondary">View Homepage</a>
                    </div>
                </div>

            <?php elseif ($section === 'users'): ?>
                <div class="dashboard-card" style="background: rgba(255,255,255,0.1); color: white;">
                    <h3>User Management</h3>
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr>
                                <th style="border: 1px solid #4b5563; padding: 10px;">Username</th>
                                <th style="border: 1px solid #4b5563; padding: 10px;">Role</th>
                                <th style="border: 1px solid #4b5563; padding: 10px;">Last Login</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="border: 1px solid #4b5563; padding: 10px;">admin</td>
                                <td style="border: 1px solid #4b5563; padding: 10px;">Administrator</td>
                                <td style="border: 1px solid #4b5563; padding: 10px;">2023-10-15 14:30</td>
                            </tr>
                            <tr>
                                <td style="border: 1px solid #4b5563; padding: 10px;">john</td>
                                <td style="border: 1px solid #4b5563; padding: 10px;">User</td>
                                <td style="border: 1px solid #4b5563; padding: 10px;">2023-10-14 09:15</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            <?php elseif ($section === 'config'): ?>
                <div class="dashboard-card" style="background: rgba(255,255,255,0.1); color: white;">
                    <h3>System Configuration</h3>
                    <p><strong>Database Password:</strong> CyberSafeDB2023!</p>
                    <p><strong>API Key:</strong> sk_live_1234567890abcdef</p>
                    <p><strong>Encryption Key:</strong> supersecretencryptionkey</p>

                    <div style="margin-top: 20px; padding: 15px; background: rgba(239, 68, 68, 0.2); border-radius: 8px;">
                        <h4 style="color: #fca5a5;">⚠️ Sensitive Information</h4>
                        <p>This information should not be publicly accessible!</p>
                    </div>
                </div>

            <?php endif; ?>

            <!-- Defacement Success Message -->
            <?php
            // Check if webshell is uploaded and executed
            $uploadDir = 'uploads/';
            $webshells = [];
            if (is_dir($uploadDir)) {
                $files = scandir($uploadDir);
                foreach ($files as $file) {
                    if (pathinfo($file, PATHINFO_EXTENSION) === 'php' && $file !== '.' && $file !== '..') {
                        $webshells[] = $file;
                    }
                }
            }

            if (!empty($webshells)): ?>
                <div style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white; padding: 25px; border-radius: 12px; margin-top: 30px; text-align: center;">
                    <h2>🎉 Congratulations!</h2>
                    <p>You've successfully uploaded a webshell: <strong><?= $webshells[0] ?></strong></p>
                    <p>Now you can execute commands and deface the website!</p>

                    <div style="margin-top: 20px;">
                        <a href="uploads/<?= $webshells[0] ?>?cmd=whoami" class="btn btn-warning" target="_blank">Test Command Execution</a>
                        <a href="index.php" class="btn btn-secondary">View Homepage</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
