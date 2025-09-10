# API Documentation

This document describes the API endpoints available in the php-tauri application.

## Overview

The php-tauri application uses a PHP backend with JSON API endpoints that are called from the frontend through Tauri's IPC (Inter-Process Communication) system.

## Communication Flow

```
Frontend (JavaScript) → Tauri (Rust) → PHP Backend → Response
```

## API Endpoints

### Hello API

**Endpoint:** `api/hello.php`

**Description:** Returns a greeting message with system information.

**Input:**
```json
{
  "name": "string (optional, default: 'world')"
}
```

**Output:**
```json
{
  "ok": true,
  "message": "Hello, {name} from PHP!",
  "timestamp": "2024-01-01T00:00:00+00:00",
  "php_version": "8.1.0",
  "os": "Linux",
  "input_received": {
    "name": "string"
  }
}
```

**Example Usage:**
```javascript
const result = await invoke('php_call', {
  script: 'api/hello.php',
  payload: { name: 'John' }
});
```

### Calculator API

**Endpoint:** `api/calculator.php`

**Description:** Performs mathematical operations.

**Input:**
```json
{
  "operation": "string (required)",
  "a": "number (required)",
  "b": "number (required for most operations)"
}
```

**Supported Operations:**
- `add` - Addition
- `subtract` - Subtraction
- `multiply` - Multiplication
- `divide` - Division
- `power` - Exponentiation
- `sqrt` - Square root (only requires `a`)

**Output (Success):**
```json
{
  "ok": true,
  "operation": "add",
  "a": 5,
  "b": 3,
  "result": 8,
  "error": null,
  "timestamp": "2024-01-01T00:00:00+00:00"
}
```

**Output (Error):**
```json
{
  "ok": false,
  "operation": "divide",
  "a": 5,
  "b": 0,
  "result": null,
  "error": "Division by zero",
  "timestamp": "2024-01-01T00:00:00+00:00"
}
```

**Example Usage:**
```javascript
const result = await invoke('php_call', {
  script: 'api/calculator.php',
  payload: { operation: 'add', a: 5, b: 3 }
});
```

### File Manager API

**Endpoint:** `api/files.php`

**Description:** Handles file system operations.

#### List Files

**Input:**
```json
{
  "action": "list",
  "path": "string (optional, default: '.')"
}
```

**Output:**
```json
{
  "ok": true,
  "files": ["file1.txt", "file2.txt", "subdir"],
  "path": "/absolute/path/to/directory",
  "timestamp": "2024-01-01T00:00:00+00:00"
}
```

#### Read File

**Input:**
```json
{
  "action": "read",
  "path": "string (required)"
}
```

**Output:**
```json
{
  "ok": true,
  "content": "file content",
  "size": 13,
  "modified": "2024-01-01T00:00:00+00:00",
  "timestamp": "2024-01-01T00:00:00+00:00"
}
```

#### Write File

**Input:**
```json
{
  "action": "write",
  "path": "string (required)",
  "content": "string (required)"
}
```

**Output:**
```json
{
  "ok": true,
  "bytes_written": 13,
  "timestamp": "2024-01-01T00:00:00+00:00"
}
```

#### Delete File/Directory

**Input:**
```json
{
  "action": "delete",
  "path": "string (required)"
}
```

**Output:**
```json
{
  "ok": true,
  "timestamp": "2024-01-01T00:00:00+00:00"
}
```

#### Get File Info

**Input:**
```json
{
  "action": "info",
  "path": "string (required)"
}
```

**Output (File Exists):**
```json
{
  "ok": true,
  "exists": true,
  "is_file": true,
  "is_dir": false,
  "size": 1024,
  "modified": "2024-01-01T00:00:00+00:00",
  "permissions": "0644",
  "timestamp": "2024-01-01T00:00:00+00:00"
}
```

**Output (File Does Not Exist):**
```json
{
  "ok": true,
  "exists": false,
  "timestamp": "2024-01-01T00:00:00+00:00"
}
```

**Example Usage:**
```javascript
// List files
const files = await invoke('php_call', {
  script: 'api/files.php',
  payload: { action: 'list', path: '.' }
});

// Read file
const content = await invoke('php_call', {
  script: 'api/files.php',
  payload: { action: 'read', path: 'test.txt' }
});

// Write file
const writeResult = await invoke('php_call', {
  script: 'api/files.php',
  payload: { action: 'write', path: 'output.txt', content: 'Hello, World!' }
});
```

## Tauri Commands

### php_call

**Description:** Calls a PHP script with optional JSON payload.

**Parameters:**
- `script` (string): Path to PHP script relative to `php/` directory
- `payload` (object, optional): JSON data to send to PHP script

**Returns:** JSON response from PHP script

**Example:**
```javascript
const result = await invoke('php_call', {
  script: 'api/hello.php',
  payload: { name: 'World' }
});
```

### get_app_info

**Description:** Returns application information.

**Parameters:** None

**Returns:**
```json
{
  "name": "php-tauri",
  "version": "0.1.0",
  "description": "PHP + Rust-Tauri desktop app",
  "platform": "darwin",
  "arch": "x86_64"
}
```

**Example:**
```javascript
const info = await invoke('get_app_info');
console.log(info.name); // "php-tauri"
```

### open_external_url

**Description:** Opens a URL in the default browser.

**Parameters:**
- `url` (string): URL to open

**Returns:** void

**Example:**
```javascript
await invoke('open_external_url', { url: 'https://github.com' });
```

### render_index

**Description:** Renders the main PHP index page as HTML.

**Parameters:** None

**Returns:** HTML string

**Example:**
```javascript
const html = await invoke('render_index');
document.body.innerHTML = html;
```

## Error Handling

### PHP Errors

PHP errors are returned in the following format:

```json
{
  "ok": false,
  "error": "Error message",
  "timestamp": "2024-01-01T00:00:00+00:00"
}
```

### Tauri Errors

Tauri errors are thrown as JavaScript exceptions:

```javascript
try {
  const result = await invoke('php_call', { script: 'api/hello.php' });
} catch (error) {
  console.error('Tauri error:', error);
}
```

## Security Considerations

### File System Access

- File operations are restricted to the application directory and subdirectories
- Path traversal attacks are prevented by path validation
- File permissions are respected

### Input Validation

- All JSON input is validated
- Numeric inputs are cast to appropriate types
- String inputs are sanitized

### Error Information

- Error messages are sanitized to prevent information leakage
- Stack traces are not exposed in production
- Sensitive file paths are masked

## Performance Considerations

### Memory Usage

- PHP memory limit is set to 128MB by default
- Large file operations use streaming when possible
- Memory is freed after each API call

### Execution Time

- PHP execution time limit is set to 30 seconds
- Long-running operations should be implemented asynchronously
- Timeout errors are handled gracefully

### Caching

- No built-in caching is implemented
- Consider implementing caching for frequently accessed data
- File system operations are not cached

## Testing

### Unit Tests

API endpoints can be tested using PHPUnit:

```bash
# Run all tests
composer test

# Run specific test
php tests/php/run_tests.php
```

### Integration Tests

Test API endpoints directly:

```bash
# Test hello API
echo '{"name":"Test"}' | php php/api/hello.php

# Test calculator API
echo '{"operation":"add","a":5,"b":3}' | php php/api/calculator.php
```

### Frontend Tests

Test frontend API calls using Vitest:

```bash
# Run frontend tests
npm run test:frontend
```

## Examples

### Complete Calculator Example

```javascript
async function calculate(operation, a, b) {
  try {
    const result = await invoke('php_call', {
      script: 'api/calculator.php',
      payload: { operation, a, b }
    });
    
    if (result.ok) {
      return result.result;
    } else {
      throw new Error(result.error);
    }
  } catch (error) {
    console.error('Calculation failed:', error);
    throw error;
  }
}

// Usage
const sum = await calculate('add', 5, 3); // 8
const product = await calculate('multiply', 4, 7); // 28
```

### File Operations Example

```javascript
async function manageFiles() {
  try {
    // List files
    const files = await invoke('php_call', {
      script: 'api/files.php',
      payload: { action: 'list', path: '.' }
    });
    console.log('Files:', files.files);
    
    // Write a file
    await invoke('php_call', {
      script: 'api/files.php',
      payload: { 
        action: 'write', 
        path: 'test.txt', 
        content: 'Hello, World!' 
      }
    });
    
    // Read the file
    const content = await invoke('php_call', {
      script: 'api/files.php',
      payload: { action: 'read', path: 'test.txt' }
    });
    console.log('Content:', content.content);
    
  } catch (error) {
    console.error('File operation failed:', error);
  }
}
```

## Troubleshooting

### Common Issues

1. **PHP Not Found**
   - Ensure PHP is installed and in PATH
   - Check `PHP_BIN` environment variable
   - Verify PHP version compatibility

2. **Permission Denied**
   - Check file system permissions
   - Ensure application has write access
   - Verify directory exists

3. **JSON Parse Errors**
   - Validate JSON input format
   - Check for special characters
   - Ensure proper encoding

4. **Timeout Errors**
   - Increase PHP execution time limit
   - Optimize long-running operations
   - Check system resources

### Debug Mode

Enable debug mode for detailed error information:

```javascript
// In development
const result = await invoke('php_call', {
  script: 'api/hello.php',
  payload: { debug: true }
});
```

### Logging

Enable logging for troubleshooting:

```php
// In PHP scripts
error_log('API call: ' . json_encode($input));
```
