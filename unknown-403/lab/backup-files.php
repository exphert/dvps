<?php
// Simulate backup file discovery challenge
$accessKey = $_GET['key'] ?? '';
$validKeys = ['backup2023', 'admin123', 'debug', 'showfiles'];

if (!in_array($accessKey, $validKeys)) {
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
        <p>Access to /backups/ requires authorization.</p>
        <hr>
    </body>
    </html>
    ');
}

// Simulated backup files
$backupFiles = [
    'database' => [
        'website_db.sql.bak' => '2023-10-15 14:30:22 | 2.4 MB | Contains user credentials',
        'config_backup.sql' => '2023-10-14 09:15:44 | 156 KB | Database configuration',
        'users_export.csv.bak' => '2023-10-13 16:45:33 | 4.1 MB | User data export'
    ],
    'application' => [
        'source_code_backup.zip' => '2023-10-16 08:20:11 | 45.2 MB | Complete source code',
        'env_backup.tar.gz' => '2023-10-15 22:10:05 | 12.3 MB | Environment files',
        'config_files.bak' => '2023-10-14 11:30:27 | 890 KB | Application configuration'
    ],
    'system' => [
        'apache_config_backup.conf' => '2023-10-16 10:15:33 | 45 KB | Web server config',
        'ssl_certificates_backup.pem' => '2023-10-15 18:40:12 | 3.2 MB | SSL certificates',
        'ssh_keys_backup.tar' => '2023-10-14 15:20:08 | 1.1 MB | SSH private keys'
    ]
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Backup Files Discovery - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container-lab">
        <div class="nav-breadcrumb">
            <a href="../../index.php">Dashboard</a> >
            <a href="../index.php?bypass=authorized">Unknown 403</a> >
            Backup Files
        </div>

        <h1>💾 Backup Files Discovery</h1>

        <div class="vuln-type">
            <h3>🎯 Challenge: Discover and access backup files</h3>
            <p><strong>Target URL:</strong> <code>/backups/</code></p>
            <p>The backup directory is protected. Find the correct access key or bypass method to view the files.</p>
        </div>

        <div class="result">
            <h3>🏆 Backup Files Discovered!</h3>
            <p><strong>Access Key Used:</strong> <code><?= htmlspecialchars($accessKey) ?></code></p>

            <div class="code-block">
                <h4>📂 /backups/</h4>
                <?php foreach ($backupFiles as $category => $files): ?>
                    <div style="margin: 20px 0; padding-left: 20px;">
                        <strong>📁 <?= ucfirst($category) ?> Backups</strong>
                        <div style="margin: 10px 0; background: #1f2937; padding: 15px; border-radius: 8px;">
                            <?php foreach ($files as $file => $info): ?>
                                <div style="margin: 8px 0; padding: 5px; border-bottom: 1px solid #374151;">
                                    <span style="color: #60a5fa;">📄 <?= $file ?></span><br>
                                    <small style="color: #9ca3af;">ℹ️ <?= $info ?></small>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="vuln-type">
            <h4>🔍 Backup File Discovery Techniques:</h4>
            <div class="bypass-list">
                <ul>
                    <li><strong>Common Extensions:</strong> .bak, .backup, .old, .save, .tmp, .temp</li>
                    <li><strong>Source Code:</strong> .zip, .tar, .tar.gz, .rar, .7z</li>
                    <li><strong>Database Dumps:</strong> .sql, .dump, .export, .mdb</li>
                    <li><strong>Configuration:</strong> .config, .conf, .ini, .env, .properties</li>
                    <li><strong>Version Control:</strong> .git/, .svn/, .hg/</li>
                </ul>
            </div>

            <h4>🚀 Common Backup File Patterns:</h4>
            <div class="code-block">
<pre>
# Database backups
database.sql.bak    db_backup.sql    backup.sql
mysql_dump.sql      production.sql.bak

# Configuration backups
config.php.bak      settings.ini.old   .env.backup
wp-config.php.save  configuration.bak

# Source code backups
source.zip          src_backup.tar.gz   code.rar
website_backup.7z   project.tar

# Common naming patterns
{file}.bak          {file}.backup      {file}.old
{file}.save         {file}.tmp         {file}.temp
{file}_{date}.bak   {file}-backup-{date}
backup_{file}       {file}-copy
</pre>
            </div>
        </div>

        <div class="vuln-type">
            <h4>🎯 Tools for Discovery:</h4>
            <div class="code-block">
<pre>
# Using dirb/gobuster
dirb http://target.com /usr/share/wordlists/dirb/common.txt
gobuster dir -u http://target.com -w common.txt

# Using ffuf
ffuf -u http://target.com/FUZZ -w wordlist.txt

# Custom wordlist for backups
echo -e "backup\nbackups\ndatabase-backup\ndb-backup\nsql-backup" > backup_words.txt

# Extension fuzzing
ffuf -u http://target.com/index.FUZZ -w extensions.txt
</pre>
            </div>
        </div>
    </div>
</body>
</html>
