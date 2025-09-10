<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\FileManager;

class FileManagerTest extends TestCase
{
    private string $testDir;
    private FileManager $fileManager;

    protected function setUp(): void
    {
        $this->testDir = sys_get_temp_dir() . '/php-tauri-test-' . uniqid();
        mkdir($this->testDir, 0755, true);
        $this->fileManager = new FileManager($this->testDir);
    }

    protected function tearDown(): void
    {
        // Clean up test directory
        if (is_dir($this->testDir)) {
            $this->removeDirectory($this->testDir);
        }
    }

    private function removeDirectory($dir)
    {
        if (!is_dir($dir)) {
            return;
        }
        
        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = $dir . DIRECTORY_SEPARATOR . $file;
            is_dir($path) ? $this->removeDirectory($path) : unlink($path);
        }
        rmdir($dir);
    }

    public function testList()
    {
        // Create test files
        file_put_contents($this->testDir . '/test1.txt', 'content1');
        file_put_contents($this->testDir . '/test2.txt', 'content2');
        mkdir($this->testDir . '/subdir');

        $result = $this->fileManager->list();
        
        $this->assertTrue($result['ok']);
        $this->assertIsArray($result['files']);
        $this->assertCount(3, $result['files']);
        $this->assertContains('test1.txt', $result['files']);
        $this->assertContains('test2.txt', $result['files']);
        $this->assertContains('subdir', $result['files']);
    }

    public function testListWithSubdirectory()
    {
        mkdir($this->testDir . '/subdir');
        file_put_contents($this->testDir . '/subdir/file.txt', 'content');

        $result = $this->fileManager->list('subdir');
        
        $this->assertTrue($result['ok']);
        $this->assertIsArray($result['files']);
        $this->assertCount(1, $result['files']);
        $this->assertContains('file.txt', $result['files']);
    }

    public function testListNonExistentDirectory()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->fileManager->list('nonexistent');
    }

    public function testRead()
    {
        $content = 'Hello, World!';
        $filePath = 'test.txt';
        file_put_contents($this->testDir . '/' . $filePath, $content);

        $result = $this->fileManager->read($filePath);
        
        $this->assertTrue($result['ok']);
        $this->assertEquals($content, $result['content']);
        $this->assertEquals(strlen($content), $result['size']);
        $this->assertIsString($result['modified']);
    }

    public function testReadNonExistentFile()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->fileManager->read('nonexistent.txt');
    }

    public function testReadDirectory()
    {
        mkdir($this->testDir . '/subdir');
        
        $this->expectException(\InvalidArgumentException::class);
        $this->fileManager->read('subdir');
    }

    public function testWrite()
    {
        $content = 'Test content';
        $filePath = 'write-test.txt';

        $result = $this->fileManager->write($filePath, $content);
        
        $this->assertTrue($result['ok']);
        $this->assertEquals(strlen($content), $result['bytes_written']);
        $this->assertTrue(file_exists($this->testDir . '/' . $filePath));
        $this->assertEquals($content, file_get_contents($this->testDir . '/' . $filePath));
    }

    public function testWriteEmptyPath()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->fileManager->write('', 'content');
    }

    public function testDeleteFile()
    {
        $filePath = 'delete-test.txt';
        file_put_contents($this->testDir . '/' . $filePath, 'content');

        $result = $this->fileManager->delete($filePath);
        
        $this->assertTrue($result['ok']);
        $this->assertFalse(file_exists($this->testDir . '/' . $filePath));
    }

    public function testDeleteDirectory()
    {
        $dirPath = 'delete-dir';
        mkdir($this->testDir . '/' . $dirPath);

        $result = $this->fileManager->delete($dirPath);
        
        $this->assertTrue($result['ok']);
        $this->assertFalse(file_exists($this->testDir . '/' . $dirPath));
    }

    public function testDeleteNonExistent()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->fileManager->delete('nonexistent.txt');
    }

    public function testInfoFile()
    {
        $content = 'Test content';
        $filePath = 'info-test.txt';
        file_put_contents($this->testDir . '/' . $filePath, $content);

        $result = $this->fileManager->info($filePath);
        
        $this->assertTrue($result['ok']);
        $this->assertTrue($result['exists']);
        $this->assertTrue($result['is_file']);
        $this->assertFalse($result['is_dir']);
        $this->assertEquals(strlen($content), $result['size']);
        $this->assertIsString($result['modified']);
        $this->assertIsString($result['permissions']);
    }

    public function testInfoDirectory()
    {
        $dirPath = 'info-dir';
        mkdir($this->testDir . '/' . $dirPath);

        $result = $this->fileManager->info($dirPath);
        
        $this->assertTrue($result['ok']);
        $this->assertTrue($result['exists']);
        $this->assertFalse($result['is_file']);
        $this->assertTrue($result['is_dir']);
        $this->assertIsString($result['modified']);
        $this->assertIsString($result['permissions']);
    }

    public function testInfoNonExistent()
    {
        $result = $this->fileManager->info('nonexistent.txt');
        
        $this->assertTrue($result['ok']);
        $this->assertFalse($result['exists']);
    }

    public function testSecurityPathTraversal()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->fileManager->read('../../../etc/passwd');
    }
}
