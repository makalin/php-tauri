# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added
- Initial project structure
- PHP backend with API endpoints
- Rust Tauri integration
- Frontend with modern UI
- Comprehensive test suite
- Build and development documentation

### Features
- Calculator API with basic mathematical operations
- File manager API for file system operations
- Hello API for testing communication
- Modern responsive frontend interface
- Cross-platform desktop application
- Hot reloading in development mode

### Technical
- PHP 8.1+ backend with PSR-4 autoloading
- Rust Tauri 2.0 for native desktop wrapper
- Vite for frontend build tooling
- Vitest for frontend unit testing
- PHPUnit for PHP unit testing
- Playwright for end-to-end testing
- ESLint and Prettier for code quality

## [0.1.0] - 2024-01-01

### Added
- Initial release
- Basic PHP + Tauri integration
- IPC mode communication
- Example API endpoints
- Cross-platform build support
- Development and production configurations

### Features
- **Hello API** - Basic greeting endpoint
- **Calculator API** - Mathematical operations
- **File Manager API** - File system operations
- **App Info API** - Application information
- **External URL Opening** - Open links in default browser

### Architecture
- **Frontend**: Vanilla HTML/CSS/JavaScript with modern styling
- **Backend**: PHP with JSON API endpoints
- **Bridge**: Rust Tauri for native desktop integration
- **Build**: Vite for frontend, Cargo for Rust, Composer for PHP

### Testing
- **Unit Tests**: PHP classes and frontend functions
- **Integration Tests**: API endpoint testing
- **E2E Tests**: Full application workflow testing
- **Coverage**: Code coverage reporting

### Documentation
- **README**: Project overview and quick start
- **DEVELOPMENT**: Development workflow and guidelines
- **BUILD**: Build process and distribution
- **API**: API documentation and examples

### Supported Platforms
- **Windows**: Windows 10+ with WebView2
- **macOS**: macOS 10.15+ with WKWebView
- **Linux**: Modern distributions with WebKit2GTK

### Dependencies
- **Node.js**: v18+
- **PHP**: v8.1+
- **Rust**: Latest stable
- **Tauri**: v2.0+

## [0.0.1] - 2023-12-01

### Added
- Project initialization
- Basic Tauri setup
- PHP integration proof of concept
- Initial documentation

---

## Development Notes

### Version Numbering
- **Major** (X.0.0): Breaking changes
- **Minor** (0.X.0): New features, backward compatible
- **Patch** (0.0.X): Bug fixes, backward compatible

### Release Process
1. Update version numbers in all config files
2. Update CHANGELOG.md with new version
3. Create git tag for the version
4. Build and test on all platforms
5. Create GitHub release with binaries
6. Update documentation if needed

### Breaking Changes
Breaking changes will be clearly marked in the changelog and will include migration instructions.

### Deprecations
Deprecated features will be marked with a deprecation notice and removal timeline.

---

## Contributing

When contributing to this project, please update this changelog as part of your pull request. Follow the existing format and include:

- Clear description of changes
- Categorization (Added, Changed, Deprecated, Removed, Fixed, Security)
- Reference to related issues or PRs
- Breaking change notices when applicable

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.
