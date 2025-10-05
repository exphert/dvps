<?php
// DVPS - PostMessage Lab
$vuln = $_GET['vuln'] ?? 'basic';
?>
<!DOCTYPE html>
<html>
<head>
    <title>PostMessage Lab - DVPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">

</head>
<body>
    <div class="container">
        <h1>📨 PostMessage Lab</h1>
        <a href="../index.php">← Back to Client-Side Labs</a>

        <div class="vuln-type">
            <h3>Vulnerability Type: <?= ucfirst($vuln) ?> PostMessage</h3>
            <p>postMessage allows cross-origin communication but can be dangerous if implemented incorrectly</p>
        </div>

        <div>
            <a href="?vuln=basic">No Origin Check</a> |
            <a href="?vuln=weak">Weak Origin Check</a> |
            <a href="?vuln=source">No Source Validation</a>
        </div>

        <div class="iframe-container">
            <!-- Main Application -->
            <div class="iframe-box">
                <h4>Main Application (trusted.com)</h4>
                <div id="mainMessages" style="height: 200px; overflow-y: scroll; border: 1px solid #ccc; padding: 10px;"></div>
                <input type="text" id="mainInput" placeholder="Message to send">
                <button onclick="sendToIframe()">Send to Iframe</button>
            </div>

            <!-- Malicious Iframe Simulation -->
            <div class="iframe-box">
                <h4>Malicious Iframe (attacker.com)</h4>
                <div id="iframeMessages" style="height: 200px; overflow-y: scroll; border: 1px solid #ccc; padding: 10px;"></div>
                <input type="text" id="iframeInput" placeholder="Message to send">
                <button onclick="sendToMain()">Send to Main</button>
            </div>
        </div>

        <div id="result" class="result"></div>

        <script>
            const mainMessages = document.getElementById('mainMessages');
            const iframeMessages = document.getElementById('iframeMessages');
            const vulnType = '<?= $vuln ?>';

            // Main window message listener (VULNERABLE)
            window.addEventListener('message', function(event) {
                let message = "Received: " + event.data;

                switch(vulnType) {
                    case 'basic':
                        // No origin check - MOST DANGEROUS
                        mainMessages.innerHTML += "<div style='color: red;'>" + message + " [Origin: " + event.origin + "]</div>";
                        processMessage(event.data);
                        break;

                    case 'weak':
                        // Weak origin check (can be bypassed)
                        if (event.origin === 'http://trusted.com' || event.origin === 'null') {
                            mainMessages.innerHTML += "<div style='color: orange;'>" + message + " [Origin: " + event.origin + "]</div>";
                            processMessage(event.data);
                        } else {
                            mainMessages.innerHTML += "<div style='color: gray;'>Blocked: " + event.origin + "</div>";
                        }
                        break;

                    case 'source':
                        // No source validation
                        mainMessages.innerHTML += "<div style='color: blue;'>" + message + " [Source: " + (event.source ? 'has source' : 'no source') + "]</div>";
                        processMessage(event.data);
                        break;
                }
            });

            function processMessage(data) {
                // Vulnerable message processing
                try {
                    if (typeof data === 'string' && data.includes('javascript:')) {
                        // Dangerous - executing JavaScript from message
                        window.location = data;
                    } else if (typeof data === 'object' && data.action === 'updateHTML') {
                        // Dangerous - direct HTML injection
                        document.getElementById('result').innerHTML = data.content;
                    } else if (data === 'stealCookies') {
                        // Cookie theft simulation
                        document.getElementById('result').innerHTML = "Cookies: " + document.cookie;
                    }
                } catch(e) {
                    console.error('Error processing message:', e);
                }
            }

            // Simulated iframe functions
            function sendToIframe() {
                const input = document.getElementById('mainInput').value;
                iframeMessages.innerHTML += "<div style='color: green;'>Sent to iframe: " + input + "</div>";
                // In real scenario, this would be: iframe.contentWindow.postMessage(...)
                simulateIframeReceive(input);
            }

            function sendToMain() {
                const input = document.getElementById('iframeInput').value;
                // Simulate malicious iframe sending message to main window
                const event = new MessageEvent('message', {
                    data: input,
                    origin: 'http://attacker.com',
                    source: window
                });
                window.dispatchEvent(event);
                iframeMessages.innerHTML += "<div style='color: green;'>Sent to main: " + input + "</div>";
            }

            function simulateIframeReceive(message) {
                // Simulate iframe receiving message
                iframeMessages.innerHTML += "<div style='color: blue;'>Received from main: " + message + "</div>";
            }
        </script>

        <div class="vuln-type">
            <h4>PostMessage Attack Vectors:</h4>
            <ul>
                <li><strong>No Origin Check:</strong> Accept messages from any origin</li>
                <li><strong>Weak Origin Check:</strong> Using indexOf() or wrong origin</li>
                <li><strong>No Source Validation:</strong> Not verifying event.source</li>
                <li><strong>Dangerous Message Processing:</strong> eval(), innerHTML, location assignment</li>
            </ul>

            <h4>Malicious Payloads to Try:</h4>
            <textarea style="width: 100%; height: 100px;">
javascript:alert(document.domain)
{"action":"updateHTML","content":"<img src=x onerror=alert(1)>"}
stealCookies
{"action":"redirect","url":"javascript:alert(1)"}
            </textarea>
        </div>
    </div>
</body>
</html>
