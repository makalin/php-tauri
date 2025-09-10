# php-tauri

**PHP + Rust-Tauri → tiny signed desktop binaries**
*No 100 MB Electron runtime; uses the OS webview (WebView2 / WKWebView / WebKitGTK).*

---

## Why?

* **Small**: ship PHP + app in \~15–30 MB, not 100s.
* **Fast**: native window, hardware-accelerated webview.
* **Signed**: platform-native code signing & notarization.
* **Portable**: single EXE/AppImage/.app bundle.
* **Secure**: no open localhost port required.

---

## What is this?

A starter kit + patterns to build desktop apps where **UI = HTML/CSS/JS**, **logic = PHP**, and **shell/native glue = Rust (Tauri)**.

You choose one of three proven integration modes:

1. **IPC Mode (recommended)**
   Call PHP scripts from Rust via `tauri::command`, capture output (JSON/HTML), and render in the webview.

2. **Custom Scheme Mode**
   Serve `php://` URLs by routing requests to PHP (no localhost server).

3. **Embedded Micro-Server Mode**
   Spawn a bundled PHP CLI (`php -S 127.0.0.1:0`) on a random loopback port (simple, but opens a local port).

This template ships with **IPC Mode** by default.

---

## Quick Start

```bash
# 1) Create
npx create-tauri-app@latest php-tauri --template vanilla
cd php-tauri

# 2) Add Rust deps
cargo add tauri@^2 tauri-plugin-shell@^2 anyhow

# 3) Add PHP runtime
# - Option A: use system PHP for dev
# - Option B: vendor a portable PHP in src-tauri/bin/php (recommended for release)
mkdir -p src-tauri/bin/php

# 4) Drop starter files (see below), then run:
pnpm tauri dev   # or: npm run tauri dev / yarn tauri dev

# 5) Build signed binaries
pnpm tauri build
```

---

## Project Structure

```
php-tauri/
├─ dist/                 # your HTML/CSS/JS
├─ php/                  # PHP domain logic
│  ├─ index.php
│  └─ api/hello.php
└─ src-tauri/
   ├─ src/
   │  └─ main.rs         # Rust ↔ PHP bridge
   ├─ tauri.conf.json
   └─ bin/php/           # embedded PHP runtime (optional)
```

---

## Frontend → Rust → PHP (IPC Mode)

### 1) UI (Vanilla/React/etc.)

```html
<button id="ping">Say Hello</button>
<pre id="out"></pre>
<script type="module">
  import { invoke } from "@tauri-apps/api/core";

  document.getElementById("ping").onclick = async () => {
    const res = await invoke("php_call", {
      script: "api/hello.php",
      payload: { name: "Mehmet" }
    });
    document.getElementById("out").textContent = JSON.stringify(res, null, 2);
  };
</script>
```

### 2) PHP (returns JSON)

`php/api/hello.php`

```php
<?php
header('Content-Type: application/json; charset=utf-8');

$stdin = stream_get_contents(STDIN);
$input = json_decode($stdin ?: "{}", true) ?: [];

$name = $input['name'] ?? 'world';
echo json_encode(['ok' => true, 'message' => "Hello, $name from PHP!"]);
```

### 3) Rust bridge

`src-tauri/src/main.rs`

```rust
#![cfg_attr(not(debug_assertions), windows_subsystem = "windows")]

use std::{path::PathBuf, process::{Command, Stdio}, io::Write};
use tauri::{Manager, Runtime};
use serde_json::Value;

fn php_bin(app: &tauri::AppHandle) -> PathBuf {
  // Prefer embedded PHP (release), fallback to system `php` (dev)
  let embedded = app.path().resolve("bin/php/php", tauri::path::BaseDirectory::Resource).ok();
  embedded.filter(|p| p.exists()).unwrap_or_else(|| PathBuf::from("php"))
}

#[tauri::command]
fn php_call(app: tauri::AppHandle, script: String, payload: Option<Value>) -> Result<Value, String> {
  let mut cmd = Command::new(php_bin(&app));
  let full = app.path().resolve(&format!("php/{}", script), tauri::path::BaseDirectory::Resource)
    .map_err(|e| e.to_string())?;

  let mut child = cmd.arg(full)
    .stdin(Stdio::piped())
    .stdout(Stdio::piped())
    .stderr(Stdio::piped())
    .spawn()
    .map_err(|e| format!("Failed to start PHP: {e}"))?;

  if let Some(json) = payload {
    let mut stdin = child.stdin.take().ok_or("Failed to open PHP stdin")?;
    stdin.write_all(json.to_string().as_bytes()).map_err(|e| e.to_string())?;
  }

  let out = child.wait_with_output().map_err(|e| e.to_string())?;
  if !out.status.success() {
    return Err(String::from_utf8_lossy(&out.stderr).to_string());
  }

  // Try JSON, else return as string
  let stdout = String::from_utf8_lossy(&out.stdout).to_string();
  serde_json::from_str(&stdout).or_else(|_| Ok(serde_json::json!({ "raw": stdout })))
}

fn main() {
  tauri::Builder::default()
    .invoke_handler(tauri::generate_handler![php_call])
    .run(tauri::generate_context!())
    .expect("error while running tauri application");
}
```

---

## `tauri.conf.json` (essentials)

```json
{
  "build": { "beforeBuildCommand": "", "beforeDevCommand": "" },
  "package": { "productName": "php-tauri", "version": "0.1.0" },
  "tauri": {
    "bundle": {
      "active": true,
      "targets": "all",
      "identifier": "com.example.phptauri",
      "resources": [
        "php/**",
        "bin/php/**"
      ],
      "externalBin": []
    },
    "security": {
      "csp": "default-src 'self' 'unsafe-inline' tauri:"
    }
  }
}
```

---

## Dev vs. Release PHP

* **Dev**: rely on system `php` (fast iteration).
* **Release**: ship a **portable PHP** inside `src-tauri/bin/php/`:

  * **Windows**: php.exe + deps (VC runtime)
  * **macOS**: universial PHP binary (arm64/x64) in `Contents/Resources/bin/php`
  * **Linux**: musl/glibc build; or depend on system PHP and mark as requirement

> Tip: strip extensions you don’t need to keep size small.

---

## Feature Ideas

* **Local SQLite** via PHP PDO (DB file lives in app data dir)
* **File system** tasks via Rust (exposed as `invoke()` APIs)
* **Crypto / keys** via Rust (e.g., sign/verify)
* **Auto-update** with Tauri updater
* **Theming**: tailwind + CSS variables

---

## Custom Scheme Mode (optional)

Map a secure scheme (e.g. `app://`) and render PHP responses as HTML:

* Register scheme in Tauri
* Route requests to a Rust handler
* Execute PHP script → return `text/html`

Pros: no localhost. Cons: slightly more setup. (See Tauri custom protocol examples + adapt with the PHP bridge above.)

---

## Code Signing & Notarization

* **Windows**: Sign with EV/standard cert (Signtool), supports SmartScreen reputation.
* **macOS**: `Developer ID Application` + **notarize**, enables Gatekeeper.
* **Linux**: AppImage signature or package-manager level signing.

Configure in `tauri.conf.json` → `tauri.bundle`.

---

## Testing

```bash
# Unit test PHP endpoints (CLI)
php php/api/hello.php <<< '{"name":"Test"}'

# UI E2E (Playwright)
pnpm exec playwright test
```

---

## FAQ

**Why not run `php -S`?**
You can (Micro-Server Mode). IPC Mode avoids opening ports and plays nicer with corporate desktops.

**Can I use Composer?**
Yes—vendor your libs into `php/vendor` and ship them as resources.

**Can I call native APIs?**
Expose Rust commands via `#[tauri::command]` and call with `invoke()`.

---

## Minimal Example (HTML render via PHP)

```php
<?php // php/index.php
$time = date('c');
?><!doctype html>
<html>
<head><meta charset="utf-8"><title>php-tauri</title></head>
<body>
  <h1>php-tauri</h1>
  <p>Time: <?= htmlspecialchars($time) ?></p>
</body>
</html>
```

```rust
// Rust command that returns rendered HTML
#[tauri::command]
fn render_index(app: tauri::AppHandle) -> Result<String, String> {
  use std::process::{Command, Stdio};
  let script = app.path().resolve("php/index.php", tauri::path::BaseDirectory::Resource)
    .map_err(|e| e.to_string())?;
  let out = Command::new(php_bin(&app))
    .arg(script).output().map_err(|e| e.to_string())?;
  Ok(String::from_utf8_lossy(&out.stdout).into())
}
```

Frontend:

```js
const html = await invoke("render_index");
document.body.innerHTML = html;
```

---

## Roadmap

* [ ] First-class **custom scheme** template
* [ ] Helper to **bundle portable PHP** per-OS
* [ ] Example with **SQLite + migrations**
* [ ] Auto-updater sample

---

## License

MIT © Mehmet T. AKALIN

---

## Credits

* **Tauri** for the native wrapper
* **PHP** for the runtime we all know and ship
* You, for keeping desktop fast & light ✨

---

**Tagline**
*“Ship PHP like it’s 2025: tiny, native, signed.”*
