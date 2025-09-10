<?php

namespace App;

/**
 * Main application class
 */
class App
{
    private string $name;
    private string $version;
    private array $config;

    public function __construct(array $config = [])
    {
        $this->name = $config['name'] ?? 'php-tauri';
        $this->version = $config['version'] ?? '0.1.0';
        $this->config = $config;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getVersion(): string
    {
        return $this->version;
    }

    public function getConfig(): array
    {
        return $this->config;
    }

    public function getInfo(): array
    {
        return [
            'name' => $this->name,
            'version' => $this->version,
            'php_version' => PHP_VERSION,
            'os' => PHP_OS_FAMILY,
            'timestamp' => date('c'),
            'config' => $this->config
        ];
    }

    public function log(string $message, string $level = 'info'): void
    {
        $timestamp = date('Y-m-d H:i:s');
        $logMessage = "[$timestamp] [$level] $message" . PHP_EOL;
        
        // In a real app, you might want to write to a log file
        // For now, we'll just output to stderr
        fwrite(STDERR, $logMessage);
    }
}
