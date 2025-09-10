<?php
/**
 * Main index page - renders HTML content
 */

$time = date('c');
$app_name = 'php-tauri';
$version = '0.1.0';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($app_name) ?></title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 2.5em;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        .info-card {
            background: rgba(255, 255, 255, 0.2);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        .info-card h3 {
            margin: 0 0 10px 0;
            font-size: 1.2em;
        }
        .info-card p {
            margin: 0;
            font-size: 0.9em;
            opacity: 0.9;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
            cursor: pointer;
            margin: 10px;
        }
        .button:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }
        .status {
            text-align: center;
            margin-top: 30px;
            padding: 20px;
            background: rgba(0, 255, 0, 0.2);
            border-radius: 10px;
            border: 1px solid rgba(0, 255, 0, 0.3);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><?= htmlspecialchars($app_name) ?></h1>
        
        <div class="info-grid">
            <div class="info-card">
                <h3>Version</h3>
                <p><?= htmlspecialchars($version) ?></p>
            </div>
            <div class="info-card">
                <h3>Platform</h3>
                <p><?= htmlspecialchars(PHP_OS_FAMILY) ?></p>
            </div>
            <div class="info-card">
                <h3>PHP Version</h3>
                <p><?= htmlspecialchars(PHP_VERSION) ?></p>
            </div>
            <div class="info-card">
                <h3>Current Time</h3>
                <p><?= htmlspecialchars($time) ?></p>
            </div>
        </div>

        <div style="text-align: center;">
            <button class="button" onclick="testApi()">Test API</button>
            <button class="button" onclick="getAppInfo()">Get App Info</button>
            <button class="button" onclick="openExternal()">Open GitHub</button>
        </div>

        <div id="output" style="margin-top: 30px; padding: 20px; background: rgba(0, 0, 0, 0.2); border-radius: 10px; min-height: 100px; font-family: monospace; white-space: pre-wrap;"></div>

        <div class="status">
            <strong>✅ PHP Backend is running successfully!</strong><br>
            <small>This page is rendered by PHP and displayed in the Tauri webview.</small>
        </div>
    </div>

    <script>
        async function testApi() {
            try {
                const { invoke } = await import('@tauri-apps/api/core');
                const result = await invoke('php_call', {
                    script: 'api/hello.php',
                    payload: { name: 'Tauri User' }
                });
                document.getElementById('output').textContent = JSON.stringify(result, null, 2);
            } catch (error) {
                document.getElementById('output').textContent = 'Error: ' + error;
            }
        }

        async function getAppInfo() {
            try {
                const { invoke } = await import('@tauri-apps/api/core');
                const result = await invoke('get_app_info');
                document.getElementById('output').textContent = JSON.stringify(result, null, 2);
            } catch (error) {
                document.getElementById('output').textContent = 'Error: ' + error;
            }
        }

        async function openExternal() {
            try {
                const { invoke } = await import('@tauri-apps/api/core');
                await invoke('open_external_url', { url: 'https://github.com/your-username/php-tauri' });
            } catch (error) {
                document.getElementById('output').textContent = 'Error: ' + error;
            }
        }
    </script>
</body>
</html>
