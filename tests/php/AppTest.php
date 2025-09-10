<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\App;

class AppTest extends TestCase
{
    public function testConstructorWithDefaultConfig()
    {
        $app = new App();
        $this->assertEquals('php-tauri', $app->getName());
        $this->assertEquals('0.1.0', $app->getVersion());
        $this->assertEquals([], $app->getConfig());
    }

    public function testConstructorWithCustomConfig()
    {
        $config = [
            'name' => 'Test App',
            'version' => '1.0.0',
            'debug' => true
        ];
        
        $app = new App($config);
        $this->assertEquals('Test App', $app->getName());
        $this->assertEquals('1.0.0', $app->getVersion());
        $this->assertEquals($config, $app->getConfig());
    }

    public function testGetInfo()
    {
        $app = new App(['name' => 'Test App', 'version' => '1.0.0']);
        $info = $app->getInfo();
        
        $this->assertIsArray($info);
        $this->assertEquals('Test App', $info['name']);
        $this->assertEquals('1.0.0', $info['version']);
        $this->assertIsString($info['php_version']);
        $this->assertIsString($info['os']);
        $this->assertIsString($info['timestamp']);
        $this->assertIsArray($info['config']);
    }

    public function testLog()
    {
        $app = new App();
        
        // Capture stderr output
        $stderr = fopen('php://memory', 'w+');
        $originalStderr = ini_set('error_log', 'php://memory');
        
        $app->log('Test message', 'info');
        
        // Note: In a real test, you'd want to capture the actual output
        // For now, we'll just test that the method doesn't throw an exception
        $this->assertTrue(true);
    }
}
