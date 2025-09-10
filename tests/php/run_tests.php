<?php
/**
 * PHP Test Runner
 * Runs all PHP unit tests
 */

require_once __DIR__ . '/../vendor/autoload.php';

use PHPUnit\Framework\TestSuite;
use PHPUnit\TextUI\TestRunner;

// Add the project's src directory to the include path
$srcPath = realpath(__DIR__ . '/../../php/src');
if ($srcPath) {
    set_include_path($srcPath . PATH_SEPARATOR . get_include_path());
}

// Autoload our classes
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../../php/src/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Create test suite
$suite = new TestSuite('php-tauri Tests');

// Add test files
$testFiles = glob(__DIR__ . '/*Test.php');
foreach ($testFiles as $testFile) {
    $suite->addTestFile($testFile);
}

// Run tests
$runner = new TestRunner();
$result = $runner->run($suite);

exit($result->wasSuccessful() ? 0 : 1);
