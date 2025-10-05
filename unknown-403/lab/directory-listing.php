<?php
// Simulate protected directory
if (!isset($_GET['access']) || $_GET['access'] !== 'granted') {
    header('HTTP/1.1 403 Forbidden');
    die('
    <!DOCTYPE HTML PUBLIC "-//IETF//DTD HTML 2.0//EN">
    <html>
    <head>
        <title>403 Forbidden</title>
        <style>body { font-family: Arial; text-align: center; padding: 50px; }</style>
    </head>
    <body>
        <h1>403 Forbidden</h1>
        <p>You don\'t have permission to access /protected-backups/ on this server.</p>
        <hr>
    </body>
    </html>
    ');
}

// Simulated directory contents
$directories = [
    'database-backups' => [
        'users.sql.bak' => 'Contains user data backup',
        'config.sql.bak' => 'Database configuration backup',
        'logs.sql.bak' => 'Application logs backup'
    ],
    'system-backups' => [
        'etc-passwd.bak' => 'System users backup',
        'shadow.bak' => 'Password hashes backup',
        'apache-config.bak' => 'Web server configuration'
    ],
    'application-backups' => [
        'source-code.zip' => 'Full application source code',
        'env-file.bak' => 'Environment variables',
        'ssh-keys.bak' => 'SSH private keys backup'
    ]
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Directory Listing Bypass - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container-lab">
        <div class="nav-breadcrumb">
            <a href="../../index.php">Dashboard</a> >
            <a href="../index.php?bypass=authorized">Unknown 403</a> >
            Directory Listing
        </div>

        <h1>📁 Directory Listing Bypass</h1>

        <div class="vuln-type">
            <h3>🎯 Challenge: Access the protected backup directory</h3>
            <p><strong>Target URL:</strong> <code>/protected-backups/</code></p>
            <p>This directory is protected with 403 Forbidden. Find a way to bypass the restriction and list its contents.</p>
        </div>

        <div class="result">
            <h3>🏆 Success! Directory listing obtained:</h3>
            <div class="code-block">
                <h4>📂 /protected-backups/</h4>
                <?php foreach ($directories as $dir => $files): ?>
                    <div style="margin: 15px 0; padding-left: 20px;">
                        <strong>📁 <?= $dir ?>/</strong>
                        <ul style="margin: 5px 0;">
                            <?php foreach ($files as $file => $description): ?>
                                <li>
                                    <span style="color: #60a5fa;">📄 <?= $file ?></span>
                                    <small style="color: #9ca3af;"> - <?= $description ?></small>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="vuln-type">
            <h4>🔧 Directory Listing Bypass Techniques:</h4>
            <div class="bypass-list">
                <ul>
                    <li><strong>URL Encoding:</strong> <code>%2e%2e%2f</code> for ../</li>
                    <li><strong>Case Variation:</strong> <code>PROTECTED-BACKUPS</code>, <code>Protected-Backups</code></li>
                    <li><strong>Trailing Characters:</strong> <code>/protected-backups/</code>, <code>/protected-backups.</code>, <code>/protected-backups </code></li>
                    <li><strong>HTTP Methods:</strong> Try <code>OPTIONS</code>, <code>HEAD</code> instead of GET</li>
                    <li><strong>Parameter Addition:</strong> <code>?list=1</code>, <code>?dir=</code>, <code>?show=all</code></li>
                    <li><strong>Header Manipulation:</strong> <code>X-Forwarded-For: 127.0.0.1</code></li>
                </ul>
            </div>

            <h4>🚀 Try These Commands:</h4>
            <div class="code-block">
<pre>
# Basic curl attempts
curl -X GET "http://target.com/protected-backups/"
curl -X OPTIONS "http://target.com/protected-backups/"
curl -X HEAD "http://target.com/protected-backups/"

# With URL encoding
curl "http://target.com/%70%72%6f%74%65%63%74%65%64%2d%62%61%63%6b%75%70%73/"

# With headers
curl -H "X-Forwarded-For: 127.0.0.1" "http://target.com/protected-backups/"
curl -H "User-Agent: Googlebot" "http://target.com/protected-backups/"

# With parameters
curl "http://target.com/protected-backups/?list=1"
curl "http://target.com/protected-backups/?debug=true"
</pre>
            </div>
        </div>

        <div class="vuln-type">
            <h4>🎯 Real-World Example:</h4>
            <p>Many web applications accidentally expose backup directories. Common patterns:</p>
            <div class="code-block">
<pre>
# Common backup directory names
/backup/          /backups/         /database-backup/
/db-backup/       /sql-backup/      /backup-files/
/backup_files/    /backup2023/      /backup_2023/
/old/             /archive/         /archives/
/temp/            /tmp/             /cache/
/logs/            /log/             /debug/
</pre>
            </div>
        </div>
    </div>
</body>
</html>
