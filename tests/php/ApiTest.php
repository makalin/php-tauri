<?php
/**
 * API Integration Tests
 * Tests the actual PHP API endpoints
 */

class ApiTest extends PHPUnit\Framework\TestCase
{
    private string $phpDir;

    protected function setUp(): void
    {
        $this->phpDir = realpath(__DIR__ . '/../../php');
        $this->assertTrue(is_dir($this->phpDir), 'PHP directory not found');
    }

    public function testHelloApi()
    {
        $input = json_encode(['name' => 'Test User']);
        $command = "cd {$this->phpDir} && echo '{$input}' | php api/hello.php";
        
        $output = shell_exec($command);
        $result = json_decode($output, true);
        
        $this->assertIsArray($result);
        $this->assertTrue($result['ok']);
        $this->assertEquals('Hello, Test User from PHP!', $result['message']);
        $this->assertArrayHasKey('timestamp', $result);
        $this->assertArrayHasKey('php_version', $result);
        $this->assertArrayHasKey('os', $result);
    }

    public function testHelloApiWithDefaultName()
    {
        $command = "cd {$this->phpDir} && echo '{}' | php api/hello.php";
        
        $output = shell_exec($command);
        $result = json_decode($output, true);
        
        $this->assertIsArray($result);
        $this->assertTrue($result['ok']);
        $this->assertEquals('Hello, world from PHP!', $result['message']);
    }

    public function testCalculatorApiAdd()
    {
        $input = json_encode([
            'operation' => 'add',
            'a' => 5,
            'b' => 3
        ]);
        $command = "cd {$this->phpDir} && echo '{$input}' | php api/calculator.php";
        
        $output = shell_exec($command);
        $result = json_decode($output, true);
        
        $this->assertIsArray($result);
        $this->assertTrue($result['ok']);
        $this->assertEquals('add', $result['operation']);
        $this->assertEquals(5, $result['a']);
        $this->assertEquals(3, $result['b']);
        $this->assertEquals(8, $result['result']);
        $this->assertNull($result['error']);
    }

    public function testCalculatorApiDivideByZero()
    {
        $input = json_encode([
            'operation' => 'divide',
            'a' => 5,
            'b' => 0
        ]);
        $command = "cd {$this->phpDir} && echo '{$input}' | php api/calculator.php";
        
        $output = shell_exec($command);
        $result = json_decode($output, true);
        
        $this->assertIsArray($result);
        $this->assertFalse($result['ok']);
        $this->assertEquals('Division by zero', $result['error']);
    }

    public function testCalculatorApiInvalidOperation()
    {
        $input = json_encode([
            'operation' => 'invalid',
            'a' => 5,
            'b' => 3
        ]);
        $command = "cd {$this->phpDir} && echo '{$input}' | php api/calculator.php";
        
        $output = shell_exec($command);
        $result = json_decode($output, true);
        
        $this->assertIsArray($result);
        $this->assertFalse($result['ok']);
        $this->assertStringContains('Invalid operation', $result['error']);
    }

    public function testFilesApiList()
    {
        $input = json_encode([
            'action' => 'list',
            'path' => '.'
        ]);
        $command = "cd {$this->phpDir} && echo '{$input}' | php api/files.php";
        
        $output = shell_exec($command);
        $result = json_decode($output, true);
        
        $this->assertIsArray($result);
        $this->assertTrue($result['ok']);
        $this->assertIsArray($result['files']);
        $this->assertArrayHasKey('path', $result);
    }

    public function testFilesApiInfo()
    {
        $input = json_encode([
            'action' => 'info',
            'path' => 'api/hello.php'
        ]);
        $command = "cd {$this->phpDir} && echo '{$input}' | php api/files.php";
        
        $output = shell_exec($command);
        $result = json_decode($output, true);
        
        $this->assertIsArray($result);
        $this->assertTrue($result['ok']);
        $this->assertTrue($result['exists']);
        $this->assertTrue($result['is_file']);
        $this->assertFalse($result['is_dir']);
        $this->assertArrayHasKey('size', $result);
        $this->assertArrayHasKey('modified', $result);
    }

    public function testFilesApiWriteAndRead()
    {
        $testFile = 'test-write-read.txt';
        $testContent = 'Hello, World!';
        
        // Write file
        $input = json_encode([
            'action' => 'write',
            'path' => $testFile,
            'content' => $testContent
        ]);
        $command = "cd {$this->phpDir} && echo '{$input}' | php api/files.php";
        
        $output = shell_exec($command);
        $result = json_decode($output, true);
        
        $this->assertIsArray($result);
        $this->assertTrue($result['ok']);
        $this->assertEquals(strlen($testContent), $result['bytes_written']);
        
        // Read file
        $input = json_encode([
            'action' => 'read',
            'path' => $testFile
        ]);
        $command = "cd {$this->phpDir} && echo '{$input}' | php api/files.php";
        
        $output = shell_exec($command);
        $result = json_decode($output, true);
        
        $this->assertIsArray($result);
        $this->assertTrue($result['ok']);
        $this->assertEquals($testContent, $result['content']);
        
        // Clean up
        unlink($this->phpDir . '/' . $testFile);
    }

    public function testFilesApiInvalidAction()
    {
        $input = json_encode([
            'action' => 'invalid',
            'path' => '.'
        ]);
        $command = "cd {$this->phpDir} && echo '{$input}' | php api/files.php";
        
        $output = shell_exec($command);
        $result = json_decode($output, true);
        
        $this->assertIsArray($result);
        $this->assertFalse($result['ok']);
        $this->assertStringContains('Invalid action', $result['error']);
    }
}
