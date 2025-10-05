<?php
session_start();
// Simulate a vulnerable company website
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberSafe Solutions - Secure Your Digital Future</title>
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
                <a href="#services">Services</a>
                <a href="#about">About</a>
                <a href="login.php">Client Login</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Secure Your Digital Future</h1>
            <p>Enterprise-grade cybersecurity solutions for modern businesses</p>
            <div class="hero-buttons">
                <a href="#services" class="btn btn-primary">Our Services</a>
                <a href="login.php" class="btn btn-secondary">Client Portal</a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services">
        <div class="container">
            <h2>Our Security Services</h2>
            <div class="services-grid">
                <div class="service-card">
                    <h3>🛡️ Penetration Testing</h3>
                    <p>Comprehensive security assessments to identify vulnerabilities in your systems.</p>
                </div>
                <div class="service-card">
                    <h3>🔐 Vulnerability Management</h3>
                    <p>Continuous monitoring and management of security vulnerabilities.</p>
                </div>
                <div class="service-card">
                    <h3>🌐 Web Application Security</h3>
                    <p>Protect your web applications from modern cyber threats.</p>
                </div>
                <div class="service-card">
                    <h3>📱 Mobile Security</h3>
                    <p>Secure your mobile applications and devices.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <h2>About CyberSafe Solutions</h2>
            <p>We are a leading cybersecurity company dedicated to protecting businesses from digital threats. Our team of experts works around the clock to ensure your systems are secure.</p>

            <div class="stats">
                <div class="stat">
                    <h3>500+</h3>
                    <p>Clients Protected</p>
                </div>
                <div class="stat">
                    <h3>99.9%</h3>
                    <p>Uptime Guarantee</p>
                </div>
                <div class="stat">
                    <h3>24/7</h3>
                    <p>Security Monitoring</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Challenge Info -->
    <section class="challenge">
        <div class="container">
            <div class="challenge-box">
                <h2>🎯 Security Challenge</h2>
                <p><strong>Objective:</strong> Deface this website by finding and exploiting vulnerabilities</p>

                <div class="challenge-steps">
                    <h4>Steps to Complete:</h4>
                    <ol>
                        <li>Bypass the login authentication</li>
                        <li>Access the admin dashboard</li>
                        <li>Upload a webshell through profile picture upload</li>
                        <li>Deface the website homepage</li>
                    </ol>
                </div>

                <div class="vulnerabilities">
                    <h4>Potential Vulnerabilities:</h4>
                    <ul>
                        <li>🔓 Authentication Bypass</li>
                        <li>📁 File Upload Bypass</li>
                        <li>💉 SQL Injection</li>
                        <li>🔍 IDOR</li>
                        <li>⚙️ Security Misconfigurations</li>
                    </ul>
                </div>

                <div class="cta-buttons">
                    <a href="login.php" class="btn btn-warning">Start Hacking →</a>
                    <a href="../index.php" class="btn btn-outline">Back to DVPS</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2023 CyberSafe Solutions. All rights reserved. | <strong>This is a vulnerable website for educational purposes</strong></p>
        </div>
    </footer>
</body>
</html>
