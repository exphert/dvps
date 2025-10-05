<?php
// DVPS - DOM XSS Lab
$vuln = $_GET['vuln'] ?? 'eval';
$input = $_GET['input'] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>DOM XSS Lab - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container">
        <h1>🎯 DOM XSS Lab</h1>
        <a href="../index.php">← Back to Client-Side Labs</a>

        <div class="vuln-type">
            <h3>Vulnerability Type: <?= ucfirst($vuln) ?> DOM XSS</h3>
            <p>DOM-based XSS occurs when client-side JavaScript uses attacker-controlled data unsafely</p>
        </div>

        <div>
            <a href="?vuln=eval">eval()</a> |
            <a href="?vuln=innerhtml">innerHTML</a> |
            <a href="?vuln=location">location</a> |
            <a href="?vuln=postmessage">postMessage</a>
        </div>

        <form method="GET">
            <input type="hidden" name="vuln" value="<?= $vuln ?>">
            Input: <input type="text" name="input" value="<?= htmlspecialchars($input) ?>" style="width: 100%;">
            <button type="submit">Test</button>
        </form>

        <div id="result" class="result"></div>

        <script>
            const urlParams = new URLSearchParams(window.location.search);
            const vulnType = urlParams.get('vuln');
            const userInput = urlParams.get('input') || '';

            // Vulnerable DOM manipulation based on type
            switch(vulnType) {
                case 'eval':
                    // Dangerous eval usage
                    try {
                        if (userInput) {
                            eval('document.getElementById("result").innerHTML = "Eval result: " + ' + userInput);
                        }
                    } catch(e) {
                        document.getElementById("result").innerHTML = "Error: " + e.message;
                    }
                    break;

                case 'innerhtml':
                    // Unsafe innerHTML usage
                    if (userInput) {
                        document.getElementById("result").innerHTML = "User input: " + userInput;
                    }
                    break;

                case 'location':
                    // Location.hash vulnerability
                    if (window.location.hash) {
                        document.getElementById("result").innerHTML = "Hash: " + decodeURIComponent(window.location.hash.substring(1));
                    }
                    break;

                case 'postmessage':
                    // postMessage vulnerability
                    window.addEventListener('message', function(e) {
                        document.getElementById("result").innerHTML = "Received: " + e.data;
                    }, false);

                    // Simulate receiving message (in real scenario this would be from another origin)
                    if (userInput) {
                        window.postMessage(userInput, '*');
                    }
                    break;
            }

            // Additional vulnerable code snippets
            if (userInput) {
                // document.write vulnerability
                if (vulnType === 'documentwrite') {
                    document.write("Welcome " + userInput);
                }

                // setTimeout/setInterval with string
                if (vulnType === 'settimeout') {
                    setTimeout("alert('Timer: " + userInput + "')", 1000);
                }
            }
        </script>

        <div class="bypass-list">
            <h4>DOM XSS Payloads:</h4>
            <ul>
                <li><strong>eval():</strong> 1; alert(1);</li>
                <li><strong>innerHTML:</strong> &lt;img src=x onerror=alert(1)&gt;</li>
                <li><strong>location.hash:</strong> #&lt;img src=x onerror=alert(1)&gt;</li>
                <li><strong>postMessage:</strong> &lt;script&gt;alert(1)&lt;/script&gt;</li>
                <li><strong>document.write:</strong> &lt;script&gt;alert(1)&lt;/script&gt;</li>
                <li><strong>setTimeout:</strong> 1'); alert(1);('</li>
            </ul>

            <h4>Try These URLs:</h4>
            <ul>
                <li>dom_xss.php?vuln=eval&input=1;alert(1)</li>
                <li>dom_xss.php?vuln=innerhtml&input=&lt;img src=x onerror=alert(1)&gt;</li>
                <li>dom_xss.php#&lt;script&gt;alert(1)&lt;/script&gt;</li>
            </ul>
        </div>
    </div>
</body>
</html>
