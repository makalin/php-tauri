# Build Guide

This guide covers how to build and distribute the php-tauri application.

## Prerequisites

### Required Tools

- **Node.js** (v18 or higher)
- **PHP** (v8.1 or higher) 
- **Rust** (latest stable)
- **Tauri CLI** (`npm install -g @tauri-apps/cli`)

### Platform-Specific Requirements

#### Windows
- **Visual Studio Build Tools** or **Visual Studio Community**
- **Windows SDK**
- **WebView2 Runtime** (usually pre-installed on Windows 10+)

#### macOS
- **Xcode Command Line Tools** (`xcode-select --install`)
- **macOS SDK**

#### Linux
- **WebKit2GTK development packages**
- **GTK3 development packages**
- **libssl development packages**

## Build Process

### 1. Install Dependencies

```bash
# Install Node.js dependencies
npm install

# Install PHP dependencies
composer install

# Install Rust dependencies (automatic on first build)
cd src-tauri
cargo build
cd ..
```

### 2. Development Build

```bash
# Start development server
npm run tauri:dev
```

This will:
- Start the Vite dev server on port 1420
- Launch the Tauri application
- Enable hot reloading for frontend changes

### 3. Production Build

```bash
# Build for production
npm run tauri:build
```

This creates platform-specific binaries in `src-tauri/target/release/bundle/`.

## Build Outputs

### Windows
- **Executable:** `php-tauri_0.1.0_x64_en-US.msi`
- **Portable:** `php-tauri.exe`

### macOS
- **App Bundle:** `php-tauri.app`
- **DMG:** `php-tauri_0.1.0_x64.dmg`

### Linux
- **AppImage:** `php-tauri_0.1.0_amd64.AppImage`
- **Debian Package:** `php-tauri_0.1.0_amd64.deb`

## Configuration

### Tauri Configuration

Edit `src-tauri/tauri.conf.json` to customize:

```json
{
  "package": {
    "productName": "php-tauri",
    "version": "0.1.0"
  },
  "tauri": {
    "bundle": {
      "identifier": "com.example.phptauri",
      "icon": ["icons/32x32.png", "icons/128x128.png"],
      "resources": ["php/**", "bin/php/**"]
    }
  }
}
```

### Build Configuration

Edit `vite.config.ts` for frontend build settings:

```typescript
export default defineConfig({
  build: {
    target: process.env.TAURI_PLATFORM == "windows" ? "chrome105" : "safari13",
    minify: !process.env.TAURI_DEBUG ? "esbuild" : false,
    sourcemap: !!process.env.TAURI_DEBUG,
  }
})
```

## PHP Runtime Bundling

### Option 1: System PHP (Development)

For development, use system PHP:

```bash
# Ensure PHP is in PATH
which php
php --version
```

### Option 2: Bundled PHP (Production)

For production builds, bundle a portable PHP runtime:

#### Windows
1. Download PHP Windows build
2. Extract to `src-tauri/bin/php/`
3. Include required DLLs

#### macOS
1. Download PHP macOS build
2. Extract to `src-tauri/bin/php/`
3. Ensure universal binary (arm64/x64)

#### Linux
1. Download PHP Linux build
2. Extract to `src-tauri/bin/php/`
3. Include required shared libraries

### PHP Configuration

Create `src-tauri/bin/php/php.ini`:

```ini
; Basic PHP configuration
memory_limit = 128M
max_execution_time = 30
error_reporting = E_ALL
display_errors = Off
log_errors = On

; Extensions
extension=json
extension=mbstring
extension=openssl
```

## Code Signing

### Windows

1. **Obtain Code Signing Certificate**
2. **Configure in tauri.conf.json:**
   ```json
   {
     "tauri": {
       "bundle": {
         "windows": {
           "certificateThumbprint": "YOUR_CERT_THUMBPRINT",
           "digestAlgorithm": "sha256",
           "timestampUrl": "http://timestamp.digicert.com"
         }
       }
     }
   }
   ```

### macOS

1. **Obtain Developer ID Certificate**
2. **Configure in tauri.conf.json:**
   ```json
   {
     "tauri": {
       "bundle": {
         "macOS": {
           "entitlements": "entitlements.plist",
           "exceptionDomain": "localhost"
         }
       }
     }
   }
   ```

3. **Notarize the app:**
   ```bash
   xcrun notarytool submit php-tauri.app --keychain-profile "notarytool" --wait
   ```

## Distribution

### Windows

1. **MSI Installer:**
   - Automatically created by Tauri
   - Includes uninstaller
   - Windows Store compatible

2. **Portable Executable:**
   - Single .exe file
   - No installation required
   - Include all dependencies

### macOS

1. **App Bundle:**
   - Drag-and-drop installation
   - Gatekeeper compatible (when signed)
   - App Store compatible (with modifications)

2. **DMG:**
   - Professional installer
   - Custom background and layout
   - Code signing and notarization

### Linux

1. **AppImage:**
   - Portable across distributions
   - No installation required
   - Include all dependencies

2. **Package Manager:**
   - Debian/Ubuntu: `.deb` package
   - Red Hat/Fedora: `.rpm` package
   - Arch: AUR package

## Troubleshooting

### Build Failures

1. **Rust Compilation Errors:**
   ```bash
   # Update Rust
   rustup update
   
   # Clean build cache
   cd src-tauri
   cargo clean
   cargo build
   ```

2. **Node.js Build Errors:**
   ```bash
   # Clear npm cache
   npm cache clean --force
   
   # Delete node_modules and reinstall
   rm -rf node_modules package-lock.json
   npm install
   ```

3. **PHP Not Found:**
   ```bash
   # Check PHP installation
   php --version
   
   # Add to PATH or set PHP_BIN environment variable
   export PHP_BIN=/path/to/php
   ```

### Runtime Issues

1. **WebView Not Loading:**
   - Check WebView2 installation (Windows)
   - Update system packages (Linux)
   - Check macOS version compatibility

2. **PHP Execution Errors:**
   - Verify PHP runtime bundling
   - Check file permissions
   - Review PHP error logs

3. **File System Access:**
   - Check Tauri permissions
   - Verify file paths
   - Review security policies

## Performance Optimization

### Build Size

1. **Minimize Dependencies:**
   - Remove unused npm packages
   - Strip PHP extensions
   - Optimize Rust dependencies

2. **Asset Optimization:**
   - Compress images
   - Minify CSS/JS
   - Remove debug code

3. **PHP Optimization:**
   - Use OPcache
   - Strip comments
   - Remove unused functions

### Runtime Performance

1. **Memory Usage:**
   - Monitor PHP memory limits
   - Optimize data structures
   - Use streaming for large files

2. **Startup Time:**
   - Lazy load modules
   - Cache compiled code
   - Minimize initial API calls

## Continuous Integration

### GitHub Actions Example

```yaml
name: Build
on: [push, pull_request]

jobs:
  build:
    runs-on: ${{ matrix.os }}
    strategy:
      matrix:
        os: [windows-latest, macos-latest, ubuntu-latest]
    
    steps:
    - uses: actions/checkout@v3
    
    - name: Setup Node.js
      uses: actions/setup-node@v3
      with:
        node-version: '18'
    
    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: '8.1'
    
    - name: Setup Rust
      uses: actions-rs/toolchain@v1
      with:
        toolchain: stable
    
    - name: Install dependencies
      run: |
        npm install
        composer install
    
    - name: Run tests
      run: npm test
    
    - name: Build application
      run: npm run tauri:build
```

## Release Process

1. **Update Version Numbers:**
   - `package.json`
   - `src-tauri/Cargo.toml`
   - `src-tauri/tauri.conf.json`

2. **Create Release Build:**
   ```bash
   npm run tauri:build
   ```

3. **Test Builds:**
   - Test on target platforms
   - Verify all features work
   - Check file permissions

4. **Create Release:**
   - Upload binaries to GitHub Releases
   - Create distribution packages
   - Update documentation

5. **Distribute:**
   - Publish to app stores
   - Update website
   - Notify users
