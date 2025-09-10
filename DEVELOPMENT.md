# Development Guide

This guide covers how to set up and develop the php-tauri application.

## Prerequisites

- **Node.js** (v18 or higher)
- **PHP** (v8.1 or higher)
- **Rust** (latest stable)
- **Tauri CLI** (`npm install -g @tauri-apps/cli`)

## Quick Start

1. **Clone and install dependencies:**
   ```bash
   git clone <repository-url>
   cd php-tauri
   npm install
   composer install
   ```

2. **Start development server:**
   ```bash
   npm run tauri:dev
   ```

3. **Run tests:**
   ```bash
   npm test
   ```

## Project Structure

```
php-tauri/
├── dist/                    # Frontend build output
│   ├── index.html
│   ├── styles.css
│   └── main.js
├── php/                     # PHP backend
│   ├── api/                 # API endpoints
│   │   ├── hello.php
│   │   ├── calculator.php
│   │   └── files.php
│   ├── src/                 # PHP classes
│   │   ├── App.php
│   │   ├── Calculator.php
│   │   └── FileManager.php
│   └── index.php            # Main PHP page
├── src-tauri/              # Rust Tauri application
│   ├── src/
│   │   └── main.rs
│   ├── Cargo.toml
│   └── tauri.conf.json
├── tests/                   # Test suites
│   ├── php/                 # PHP unit tests
│   ├── frontend/            # Frontend unit tests
│   └── e2e/                 # End-to-end tests
└── dist/                    # Built application
```

## Development Workflow

### Frontend Development

The frontend is built with vanilla HTML, CSS, and JavaScript using Vite as the build tool.

- **Entry point:** `dist/index.html`
- **Main script:** `dist/main.js`
- **Styles:** `dist/styles.css`

To modify the frontend:
1. Edit files in the `dist/` directory
2. The development server will hot-reload changes
3. Use `npm run build` to create production builds

### PHP Backend Development

The PHP backend provides API endpoints that are called from the frontend through Tauri.

- **API endpoints:** `php/api/`
- **Classes:** `php/src/`
- **Main page:** `php/index.php`

To add new API endpoints:
1. Create a new PHP file in `php/api/`
2. Follow the JSON input/output pattern
3. Add corresponding frontend calls in `dist/main.js`

### Rust Tauri Integration

The Rust code bridges the frontend and PHP backend.

- **Main file:** `src-tauri/src/main.rs`
- **Configuration:** `src-tauri/tauri.conf.json`

To add new Tauri commands:
1. Add the command function in `main.rs`
2. Register it in the `invoke_handler`
3. Call it from the frontend using `invoke()`

## Testing

### PHP Tests

```bash
# Run all PHP tests
npm run test:php

# Run with coverage
composer test-coverage

# Run specific test file
php tests/php/run_tests.php
```

### Frontend Tests

```bash
# Run frontend unit tests
npm run test:frontend

# Run with watch mode
npx vitest watch
```

### End-to-End Tests

```bash
# Run E2E tests
npm run test:e2e

# Run with UI
npm run test:e2e:ui
```

## Building

### Development Build

```bash
npm run tauri:dev
```

### Production Build

```bash
npm run tauri:build
```

This creates platform-specific binaries in `src-tauri/target/release/bundle/`.

## Code Quality

### Linting

```bash
# Lint JavaScript/TypeScript
npm run lint

# Fix linting issues
npm run lint:fix
```

### Formatting

```bash
# Format code
npm run format

# Check formatting
npm run format:check
```

## Debugging

### Frontend Debugging

- Use browser dev tools in the Tauri window
- Add `console.log()` statements
- Use the Vite dev server for hot reloading

### PHP Debugging

- Add `error_log()` statements
- Check Tauri console for PHP errors
- Use `var_dump()` for variable inspection

### Rust Debugging

- Use `println!()` for console output
- Enable debug logging in `tauri.conf.json`
- Use Rust debugger with IDE integration

## Common Issues

### PHP Not Found

If you get "PHP not found" errors:
1. Ensure PHP is in your PATH
2. Or set the `PHP_BIN` environment variable
3. For production, bundle PHP in `src-tauri/bin/php/`

### Tauri Build Errors

If Tauri build fails:
1. Check Rust installation: `rustc --version`
2. Update Tauri CLI: `npm install -g @tauri-apps/cli@latest`
3. Clear build cache: `rm -rf src-tauri/target`

### Frontend Not Loading

If the frontend doesn't load:
1. Check Vite dev server is running on port 1420
2. Verify `tauri.conf.json` dev server URL
3. Check browser console for errors

## Performance Tips

1. **Minimize PHP calls** - Batch operations when possible
2. **Use efficient data structures** - JSON for API communication
3. **Optimize images** - Use appropriate formats and sizes
4. **Enable production optimizations** - Minify CSS/JS in production builds

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests for new functionality
5. Run the test suite
6. Submit a pull request

## Resources

- [Tauri Documentation](https://tauri.app/)
- [PHP Documentation](https://www.php.net/docs.php)
- [Vite Documentation](https://vitejs.dev/)
- [Playwright Testing](https://playwright.dev/)
