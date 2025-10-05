<?php
// DVPS - IDOR Lab
$vuln = $_GET['vuln'] ?? 'basic';
$user_id = $_GET['user_id'] ?? '1001';

// Simulated user database
$users = [
    '1001' => ['name' => 'John Doe', 'email' => 'john@dvps.com', 'balance' => 5000, 'ssn' => '123-45-6789'],
    '1002' => ['name' => 'Alice Smith', 'email' => 'alice@dvps.com', 'balance' => 7500, 'ssn' => '987-65-4321'],
    '1003' => ['name' => 'Bob Johnson', 'email' => 'bob@dvps.com', 'balance' => 3000, 'ssn' => '456-78-9012'],
    'admin' => ['name' => 'Administrator', 'email' => 'admin@dvps.com', 'balance' => 999999, 'ssn' => '000-00-0000']
];

$current_user = '1001'; // Simulated logged-in user
$user_data = $users[$user_id] ?? null;
?>
<!DOCTYPE html>
<html>
<head>
    <title>IDOR Lab - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container">
        <h1>🔓 IDOR Lab</h1>
        <a href="../index.php">← Back to Access Control Labs</a>

        <div class="vuln-type">
            <h3>Vulnerability Type: <?= ucfirst($vuln) ?> IDOR</h3>
            <p>You are logged in as User ID: <?= $current_user ?></p>
            <p>Try accessing other user IDs: 1002, 1003, admin</p>
        </div>

        <form method="GET">
            <input type="hidden" name="vuln" value="<?= $vuln ?>">
            View User ID: <input type="text" name="user_id" value="<?= htmlspecialchars($user_id) ?>">
            <button type="submit">View Profile</button>
        </form>

        <?php if ($user_data): ?>
            <div class="user-data">
                <h3>User Profile: <?= $user_data['name'] ?></h3>
                <p><strong>Email:</strong> <?= $user_data['email'] ?></p>
                <p><strong>Balance:</strong> $<?= $user_data['balance'] ?></p>
                <p><strong>SSN:</strong> <?= $user_data['ssn'] ?></p>

                <?php if ($user_id !== $current_user): ?>
                    <div class="warning">
                        ⚠️ You are viewing another user's sensitive data!
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="warning">User not found!</div>
        <?php endif; ?>

        <div class="vuln-type">
            <h4>IDOR Attack Vectors:</h4>
            <ul>
                <li>Change user_id parameter to access other accounts</li>
                <li>Try sequential IDs (1001, 1002, 1003...)</li>
                <li>Try privileged accounts (admin, root, system)</li>
                <li>Use UUID prediction if applicable</li>
            </ul>
        </div>
    </div>
</body>
</html>
