<?php
/**
 * Calculator API endpoint
 * Performs basic mathematical operations
 */

header('Content-Type: application/json; charset=utf-8');

$stdin = stream_get_contents(STDIN);
$input = json_decode($stdin ?: "{}", true) ?: [];

$operation = $input['operation'] ?? '';
$a = floatval($input['a'] ?? 0);
$b = floatval($input['b'] ?? 0);

$result = null;
$error = null;

switch ($operation) {
    case 'add':
        $result = $a + $b;
        break;
    case 'subtract':
        $result = $a - $b;
        break;
    case 'multiply':
        $result = $a * $b;
        break;
    case 'divide':
        if ($b == 0) {
            $error = 'Division by zero';
        } else {
            $result = $a / $b;
        }
        break;
    case 'power':
        $result = pow($a, $b);
        break;
    case 'sqrt':
        if ($a < 0) {
            $error = 'Cannot calculate square root of negative number';
        } else {
            $result = sqrt($a);
        }
        break;
    default:
        $error = 'Invalid operation. Supported: add, subtract, multiply, divide, power, sqrt';
}

$response = [
    'ok' => $error === null,
    'operation' => $operation,
    'a' => $a,
    'b' => $b,
    'result' => $result,
    'error' => $error,
    'timestamp' => date('c')
];

echo json_encode($response, JSON_PRETTY_PRINT);
