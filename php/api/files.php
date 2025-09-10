<?php
/**
 * File operations API endpoint
 * Handles file system operations
 */

header('Content-Type: application/json; charset=utf-8');

$stdin = stream_get_contents(STDIN);
$input = json_decode($stdin ?: "{}", true) ?: [];

$action = $input['action'] ?? '';
$path = $input['path'] ?? '';
$content = $input['content'] ?? '';

$response = ['ok' => false, 'action' => $action, 'timestamp' => date('c')];

try {
    switch ($action) {
        case 'list':
            if (empty($path)) {
                $path = '.';
            }
            if (is_dir($path)) {
                $files = scandir($path);
                $files = array_filter($files, function($file) {
                    return $file !== '.' && $file !== '..';
                });
                $response['ok'] = true;
                $response['files'] = array_values($files);
                $response['path'] = realpath($path);
            } else {
                $response['error'] = 'Directory not found';
            }
            break;

        case 'read':
            if (file_exists($path)) {
                $response['ok'] = true;
                $response['content'] = file_get_contents($path);
                $response['size'] = filesize($path);
                $response['modified'] = date('c', filemtime($path));
            } else {
                $response['error'] = 'File not found';
            }
            break;

        case 'write':
            if (empty($path)) {
                $response['error'] = 'Path is required';
            } else {
                $result = file_put_contents($path, $content);
                if ($result !== false) {
                    $response['ok'] = true;
                    $response['bytes_written'] = $result;
                } else {
                    $response['error'] = 'Failed to write file';
                }
            }
            break;

        case 'delete':
            if (file_exists($path)) {
                if (is_dir($path)) {
                    $response['ok'] = rmdir($path);
                    if (!$response['ok']) {
                        $response['error'] = 'Failed to delete directory';
                    }
                } else {
                    $response['ok'] = unlink($path);
                    if (!$response['ok']) {
                        $response['error'] = 'Failed to delete file';
                    }
                }
            } else {
                $response['error'] = 'File or directory not found';
            }
            break;

        case 'info':
            if (file_exists($path)) {
                $response['ok'] = true;
                $response['exists'] = true;
                $response['is_file'] = is_file($path);
                $response['is_dir'] = is_dir($path);
                $response['size'] = filesize($path);
                $response['modified'] = date('c', filemtime($path));
                $response['permissions'] = substr(sprintf('%o', fileperms($path)), -4);
            } else {
                $response['ok'] = true;
                $response['exists'] = false;
            }
            break;

        default:
            $response['error'] = 'Invalid action. Supported: list, read, write, delete, info';
    }
} catch (Exception $e) {
    $response['error'] = $e->getMessage();
}

echo json_encode($response, JSON_PRETTY_PRINT);
