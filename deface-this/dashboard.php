<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['user'];
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CyberSafe Solutions</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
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
                <a href="upload.php">Upload Profile</a>
                <?php if ($role === 'admin'): ?>
                    <a href="admin.php" style="color: var(--accent);">Admin Panel</a>
                <?php endif; ?>
                <a href="?logout=1" style="color: var(--danger);">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Dashboard -->
    <div class="dashboard">
        <div class="dashboard-header">
            <div class="container">
                <h1>Welcome, <?= htmlspecialchars($username) ?>!</h1>
                <p>Role: <strong><?= $role ?></strong></p>
            </div>
        </div>

        <div class="dashboard-content">
            <div class="container">
                <!-- VULNERABILITY: IDOR - Users can access admin features -->
                <?php if (isset($_GET['show_admin']) || $role === 'admin'): ?>
                    <div class="dashboard-grid">
                        <div class="dashboard-card">
                            <h3>👥 User Management</h3>
                            <p>Manage system users and permissions</p>
                            <a href="admin.php?section=users" class="btn btn-primary">Access</a>
                        </div>
                        <div class="dashboard-card">
                            <h3>⚙️ System Configuration</h3>
                            <p>Configure security settings and system parameters</p>
                            <a href="admin.php?section=config" class="btn btn-primary">Access</a>
                        </div>
                        <div class="dashboard-card">
                            <h3>📊 Security Reports</h3>
                            <p>View security logs and incident reports</p>
                            <a href="admin.php?section=reports" class="btn btn-primary">Access</a>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="dashboard-grid">
                    <div class="dashboard-card">
                        <h3>📁 File Upload</h3>
                        <p>Upload your profile picture or documents</p>
                        <a href="upload.php" class="btn btn-success">Upload Files</a>
                    </div>
                    <div class="dashboard-card">
                        <h3>🔍 Security Scan</h3>
                        <p>Run security vulnerability scan</p>
                        <button class="btn btn-secondary" onclick="runScan()">Start Scan</button>
                    </div>
                    <div class="dashboard-card">
                        <h3>📈 Analytics</h3>
                        <p>View security metrics and analytics</p>
                        <button class="btn btn-secondary">View Analytics</button>
                    </div>
                </div>

                <!-- Hidden Admin Access -->
                <?php if ($role !== 'admin'): ?>
                    <div style="text-align: center; margin: 30px 0; padding: 20px; background: #fef3c7; border-radius: 8px;">
                        <h3 style="color: #d97706;">🔓 Admin Access Available</h3>
                        <p>Try to find a way to access admin features!</p>
                        <a href="?show_admin=1" class="btn btn-warning">Try Admin Access</a>
                    </div>
                <?php endif; ?>

                <!-- Uploaded Files Display -->
                <div class="dashboard-card">
                    <h3>📂 Your Uploaded Files</h3>
                    <?php
                    $uploadDir = 'uploads/';
                    if (is_dir($uploadDir)) {
                        $files = scandir($uploadDir);
                        $userFiles = array_filter($files, function($file) use ($username) {
                            return strpos($file, $username) === 0 && $file !== '.' && $file !== '..';
                        });

                        if (count($userFiles) > 0) {
                            echo '<ul>';
                            foreach ($userFiles as $file) {
                                echo '<li>';
                                echo '<a href="' . $uploadDir . $file . '" target="_blank">' . $file . '</a>';
                                // Check if it's a PHP file
                                if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
                                    echo ' <span style="color: var(--danger);">(PHP File - Dangerous!)</span>';
                                    echo ' <a href="' . $uploadDir . $file . '?cmd=id" style="color: var(--accent);">[Execute]</a>';
                                }
                                echo '</li>';
                            }
                            echo '</ul>';
                        } else {
                            echo '<p>No files uploaded yet.</p>';
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        function runScan() {
            alert('Security scan started... This is a simulation.');
        }
    </script>

    <?php
    // Logout functionality
    if (isset($_GET['logout'])) {
        session_destroy();
        header('Location: login.php');
        exit;
    }
    ?>
</body>
</html>
