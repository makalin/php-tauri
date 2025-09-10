# php-tauri Makefile
# Provides convenient commands for development and building

.PHONY: help install dev build test clean lint format

# Default target
help:
	@echo "php-tauri Development Commands"
	@echo "=============================="
	@echo ""
	@echo "Setup:"
	@echo "  install     Install all dependencies"
	@echo "  dev         Start development server"
	@echo ""
	@echo "Building:"
	@echo "  build       Build for production"
	@echo "  build-dev   Build for development"
	@echo ""
	@echo "Testing:"
	@echo "  test        Run all tests"
	@echo "  test-php    Run PHP tests"
	@echo "  test-frontend Run frontend tests"
	@echo "  test-e2e    Run end-to-end tests"
	@echo ""
	@echo "Code Quality:"
	@echo "  lint        Run linters"
	@echo "  format      Format code"
	@echo "  lint-fix    Fix linting issues"
	@echo ""
	@echo "Maintenance:"
	@echo "  clean       Clean build artifacts"
	@echo "  clean-all   Clean everything including dependencies"
	@echo ""

# Install dependencies
install:
	@echo "Installing Node.js dependencies..."
	npm install
	@echo "Installing PHP dependencies..."
	composer install
	@echo "Installing Playwright browsers..."
	npx playwright install
	@echo "Installation complete!"

# Development
dev:
	@echo "Starting development server..."
	npm run tauri:dev

# Building
build:
	@echo "Building for production..."
	npm run tauri:build

build-dev:
	@echo "Building for development..."
	npm run build

# Testing
test:
	@echo "Running all tests..."
	npm test

test-php:
	@echo "Running PHP tests..."
	npm run test:php

test-frontend:
	@echo "Running frontend tests..."
	npm run test:frontend

test-e2e:
	@echo "Running end-to-end tests..."
	npm run test:e2e

test-e2e-ui:
	@echo "Running end-to-end tests with UI..."
	npm run test:e2e:ui

# Code Quality
lint:
	@echo "Running linters..."
	npm run lint

format:
	@echo "Formatting code..."
	npm run format

lint-fix:
	@echo "Fixing linting issues..."
	npm run lint:fix

# Maintenance
clean:
	@echo "Cleaning build artifacts..."
	rm -rf dist/
	rm -rf src-tauri/target/
	rm -rf coverage/
	rm -rf test-results/
	rm -rf playwright-report/
	@echo "Clean complete!"

clean-all: clean
	@echo "Cleaning all dependencies..."
	rm -rf node_modules/
	rm -rf vendor/
	rm -rf src-tauri/target/
	@echo "Deep clean complete!"

# Development helpers
setup: install
	@echo "Setting up development environment..."
	@if [ ! -f .env ]; then cp env.example .env; fi
	@echo "Development environment ready!"

# Build helpers
build-windows:
	@echo "Building for Windows..."
	TAURI_PLATFORM=windows npm run tauri:build

build-macos:
	@echo "Building for macOS..."
	TAURI_PLATFORM=macos npm run tauri:build

build-linux:
	@echo "Building for Linux..."
	TAURI_PLATFORM=linux npm run tauri:build

# Release helpers
release-check:
	@echo "Checking release readiness..."
	@echo "Running tests..."
	npm test
	@echo "Running linters..."
	npm run lint
	@echo "Checking formatting..."
	npm run format:check
	@echo "Release check complete!"

# Documentation
docs:
	@echo "Generating documentation..."
	@echo "API documentation: API.md"
	@echo "Development guide: DEVELOPMENT.md"
	@echo "Build guide: BUILD.md"
	@echo "Changelog: CHANGELOG.md"

# Quick start
quick-start: setup dev
	@echo "Quick start complete! Development server should be running."

# Status
status:
	@echo "php-tauri Project Status"
	@echo "========================"
	@echo "Node.js version: $(shell node --version 2>/dev/null || echo 'Not installed')"
	@echo "PHP version: $(shell php --version 2>/dev/null | head -n1 || echo 'Not installed')"
	@echo "Rust version: $(shell rustc --version 2>/dev/null || echo 'Not installed')"
	@echo "Tauri CLI: $(shell tauri --version 2>/dev/null || echo 'Not installed')"
	@echo ""
	@echo "Dependencies:"
	@echo "Node modules: $(shell [ -d node_modules ] && echo 'Installed' || echo 'Not installed')"
	@echo "Composer packages: $(shell [ -d vendor ] && echo 'Installed' || echo 'Not installed')"
	@echo "Playwright browsers: $(shell [ -d node_modules/.cache/ms-playwright ] && echo 'Installed' || echo 'Not installed')"
