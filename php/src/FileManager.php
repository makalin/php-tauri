<?php

namespace App;

/**
 * File manager class for file system operations
 */
class FileManager
{
    private string $basePath;

    public function __construct(string $basePath = '.')
    {
        $this->basePath = realpath($basePath) ?: $basePath;
    }

    public function list(string $path = ''): array
    {
        $fullPath = $this->getFullPath($path);
        
        if (!is_dir($fullPath)) {
            throw new \InvalidArgumentException("Directory not found: $path");
        }

        $files = scandir($fullPath);
        $files = array_filter($files, function($file) {
            return $file !== '.' && $file !== '..';
        });

        return [
            'ok' => true,
            'files' => array_values($files),
            'path' => $fullPath
        ];
    }

    public function read(string $path): array
    {
        $fullPath = $this->getFullPath($path);
        
        if (!file_exists($fullPath)) {
            throw new \InvalidArgumentException("File not found: $path");
        }

        if (!is_file($fullPath)) {
            throw new \InvalidArgumentException("Path is not a file: $path");
        }

        return [
            'ok' => true,
            'content' => file_get_contents($fullPath),
            'size' => filesize($fullPath),
            'modified' => date('c', filemtime($fullPath))
        ];
    }

    public function write(string $path, string $content): array
    {
        $fullPath = $this->getFullPath($path);
        
        $result = file_put_contents($fullPath, $content);
        if ($result === false) {
            throw new \RuntimeException("Failed to write file: $path");
        }

        return [
            'ok' => true,
            'bytes_written' => $result
        ];
    }

    public function delete(string $path): array
    {
        $fullPath = $this->getFullPath($path);
        
        if (!file_exists($fullPath)) {
            throw new \InvalidArgumentException("File or directory not found: $path");
        }

        $success = is_dir($fullPath) ? rmdir($fullPath) : unlink($fullPath);
        
        if (!$success) {
            throw new \RuntimeException("Failed to delete: $path");
        }

        return ['ok' => true];
    }

    public function info(string $path): array
    {
        $fullPath = $this->getFullPath($path);
        
        if (!file_exists($fullPath)) {
            return [
                'ok' => true,
                'exists' => false
            ];
        }

        return [
            'ok' => true,
            'exists' => true,
            'is_file' => is_file($fullPath),
            'is_dir' => is_dir($fullPath),
            'size' => filesize($fullPath),
            'modified' => date('c', filemtime($fullPath)),
            'permissions' => substr(sprintf('%o', fileperms($fullPath)), -4)
        ];
    }

    private function getFullPath(string $path): string
    {
        if (empty($path)) {
            return $this->basePath;
        }

        $fullPath = realpath($this->basePath . DIRECTORY_SEPARATOR . $path);
        
        // Security check: ensure the resolved path is within base path
        if ($fullPath === false || !str_starts_with($fullPath, $this->basePath)) {
            throw new \InvalidArgumentException("Invalid path: $path");
        }

        return $fullPath;
    }
}
