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

#[tauri::command]
fn render_index(app: tauri::AppHandle) -> Result<String, String> {
  use std::process::{Command, Stdio};
  let script = app.path().resolve("php/index.php", tauri::path::BaseDirectory::Resource)
    .map_err(|e| e.to_string())?;
  let out = Command::new(php_bin(&app))
    .arg(script).output().map_err(|e| e.to_string())?;
  Ok(String::from_utf8_lossy(&out.stdout).into())
}

#[tauri::command]
fn get_app_info() -> Result<Value, String> {
  Ok(serde_json::json!({
    "name": "php-tauri",
    "version": "0.1.0",
    "description": "PHP + Rust-Tauri desktop app",
    "platform": std::env::consts::OS,
    "arch": std::env::consts::ARCH
  }))
}

#[tauri::command]
fn open_external_url(url: String) -> Result<(), String> {
  tauri::api::shell::open(&url, None)
    .map_err(|e| e.to_string())
}

fn main() {
  tauri::Builder::default()
    .plugin(tauri_plugin_shell::init())
    .invoke_handler(tauri::generate_handler![
      php_call,
      render_index,
      get_app_info,
      open_external_url
    ])
    .run(tauri::generate_context!())
    .expect("error while running tauri application");
}
