<?php
/**
 * Hello API endpoint
 * Returns a JSON response with greeting message
 */

header('Content-Type: application/json; charset=utf-8');

// Read input from stdin
$stdin = stream_get_contents(STDIN);
$input = json_decode($stdin ?: "{}", true) ?: [];

$name = $input['name'] ?? 'world';
$timestamp = date('c');
$php_version = PHP_VERSION;
$os = PHP_OS_FAMILY;

$response = [
    'ok' => true,
    'message' => "Hello, $name from PHP!",
    'timestamp' => $timestamp,
    'php_version' => $php_version,
    'os' => $os,
    'input_received' => $input
];

echo json_encode($response, JSON_PRETTY_PRINT);
