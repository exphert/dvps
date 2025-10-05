<?php
// DVPS - Business Logic Lab
session_start();
$vuln = $_GET['vuln'] ?? 'pricing';

// Simulated shopping cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
    $_SESSION['balance'] = 1000;
}

$message = '';

if ($_POST) {
    switch($vuln) {
        case 'pricing':
            // Price manipulation
            $item = $_POST['item'];
            $price = $_POST['price'];
            $quantity = $_POST['quantity'];

            $_SESSION['cart'][] = [
                'item' => $item,
                'price' => $price,
                'quantity' => $quantity,
                'total' => $price * $quantity
            ];
            $message = "Added $item to cart at price $$price each";
            break;

        case 'negative':
            // Negative quantity/price
            $item = $_POST['item'];
            $price = $_POST['price'];
            $quantity = $_POST['quantity'];

            if ($quantity < 0) {
                // Negative quantity increases balance
                $_SESSION['balance'] += abs($price * $quantity);
                $message = "Negative quantity processed! Balance increased.";
            } else {
                $_SESSION['cart'][] = [
                    'item' => $item,
                    'price' => $price,
                    'quantity' => $quantity
                ];
                $message = "Added $item to cart";
            }
            break;

        case 'workflow':
            // Workflow bypass
            $step = $_POST['step'];

            if ($step === '3' && !isset($_SESSION['completed_step_2'])) {
                $message = "Error: Cannot skip step 2!";
            } else {
                $_SESSION['current_step'] = $step;
                $message = "Moved to step $step";

                if ($step === '2') {
                    $_SESSION['completed_step_2'] = true;
                }
            }
            break;
    }
}

// Checkout function
if (isset($_GET['checkout'])) {
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['total'] ?? $item['price'] * $item['quantity'];
    }

    if ($_SESSION['balance'] >= $total) {
        $_SESSION['balance'] -= $total;
        $message = "Checkout successful! Total: $$total";
        $_SESSION['cart'] = [];
    } else {
        $message = "Insufficient funds for checkout!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Business Logic Lab - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container">
        <h1>💼 Business Logic Lab</h1>
        <a href="../index.php">← Back to Server Security Labs</a>

        <div class="vuln-type">
            <h3>Vulnerability Type: <?= ucfirst($vuln) ?> Business Logic</h3>
            <p>Current Balance: <span class="balance">$<?= $_SESSION['balance'] ?></span></p>
            <p>Try these attacks:</p>
            <ul>
                <li><strong>Price Manipulation:</strong> Change item prices client-side</li>
                <li><strong>Negative Values:</strong> Use negative quantities/prices</li>
                <li><strong>Workflow Bypass:</strong> Skip validation steps</li>
                <li><strong>Quantity Limits:</strong> Exceed maximum allowed quantities</li>
            </ul>
        </div>

        <div>
            <a href="?vuln=pricing">Price Manipulation</a> |
            <a href="?vuln=negative">Negative Values</a> |
            <a href="?vuln=workflow">Workflow Bypass</a>
        </div>

        <?php if ($vuln === 'pricing' || $vuln === 'negative'): ?>
            <form method="POST">
                <input type="hidden" name="vuln" value="<?= $vuln ?>">
                Item: <input type="text" name="item" value="Laptop"><br>
                Price: <input type="number" name="price" value="1000" step="0.01"><br>
                Quantity: <input type="number" name="quantity" value="1"><br>
                <button type="submit">Add to Cart</button>
            </form>

            <?php if (!empty($_SESSION['cart'])): ?>
                <div class="cart">
                    <h4>Shopping Cart:</h4>
                    <?php foreach ($_SESSION['cart'] as $index => $item): ?>
                        <div>
                            <?= $item['item'] ?> -
                            $<?= $item['price'] ?> x
                            <?= $item['quantity'] ?> =
                            $<?= $item['total'] ?? $item['price'] * $item['quantity'] ?>
                        </div>
                    <?php endforeach; ?>
                    <a href="?vuln=<?= $vuln ?>&checkout=1">Checkout</a>
                </div>
            <?php endif; ?>

        <?php elseif ($vuln === 'workflow'): ?>
            <form method="POST">
                <input type="hidden" name="vuln" value="<?= $vuln ?>">
                Go to Step:
                <select name="step">
                    <option value="1">Step 1 - Personal Info</option>
                    <option value="2">Step 2 - Payment Info</option>
                    <option value="3">Step 3 - Confirmation</option>
                </select>
                <button type="submit">Go</button>
            </form>

            <div class="vuln-type">
                <p><strong>Current Step:</strong> <?= $_SESSION['current_step'] ?? '1' ?></p>
                <p><strong>Step 2 Completed:</strong> <?= isset($_SESSION['completed_step_2']) ? 'Yes' : 'No' ?></p>
            </div>
        <?php endif; ?>

        <?php if ($message): ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?>

        <div class="vuln-type">
            <h4>Business Logic Flaws:</h4>
            <ul>
                <li>Price manipulation in hidden fields</li>
                <li>Negative quantities causing credit</li>
                <li>Workflow step skipping</li>
                <li>Concurrent inventory checks</li>
                <li>Coupon code abuse</li>
            </ul>
        </div>
    </div>
</body>
</html>
