<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Calculator;

class CalculatorTest extends TestCase
{
    private Calculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new Calculator();
    }

    public function testAdd()
    {
        $this->assertEquals(5, $this->calculator->add(2, 3));
        $this->assertEquals(0, $this->calculator->add(-1, 1));
        $this->assertEquals(10.5, $this->calculator->add(5.2, 5.3));
    }

    public function testSubtract()
    {
        $this->assertEquals(1, $this->calculator->subtract(3, 2));
        $this->assertEquals(-2, $this->calculator->subtract(1, 3));
        $this->assertEquals(0.1, $this->calculator->subtract(5.3, 5.2), '', 0.01);
    }

    public function testMultiply()
    {
        $this->assertEquals(6, $this->calculator->multiply(2, 3));
        $this->assertEquals(0, $this->calculator->multiply(0, 5));
        $this->assertEquals(-10, $this->calculator->multiply(-2, 5));
    }

    public function testDivide()
    {
        $this->assertEquals(2, $this->calculator->divide(6, 3));
        $this->assertEquals(2.5, $this->calculator->divide(5, 2));
        $this->assertEquals(0.5, $this->calculator->divide(1, 2));
    }

    public function testDivideByZero()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Division by zero');
        $this->calculator->divide(5, 0);
    }

    public function testPower()
    {
        $this->assertEquals(8, $this->calculator->power(2, 3));
        $this->assertEquals(1, $this->calculator->power(5, 0));
        $this->assertEquals(0.25, $this->calculator->power(2, -2));
    }

    public function testSqrt()
    {
        $this->assertEquals(3, $this->calculator->sqrt(9));
        $this->assertEquals(5, $this->calculator->sqrt(25));
        $this->assertEquals(0, $this->calculator->sqrt(0));
    }

    public function testSqrtNegative()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Cannot calculate square root of negative number');
        $this->calculator->sqrt(-1);
    }

    public function testCalculateAdd()
    {
        $result = $this->calculator->calculate('add', 2, 3);
        $this->assertTrue($result['ok']);
        $this->assertEquals('add', $result['operation']);
        $this->assertEquals(2, $result['a']);
        $this->assertEquals(3, $result['b']);
        $this->assertEquals(5, $result['result']);
        $this->assertNull($result['error']);
    }

    public function testCalculateDivideByZero()
    {
        $result = $this->calculator->calculate('divide', 5, 0);
        $this->assertFalse($result['ok']);
        $this->assertEquals('divide', $result['operation']);
        $this->assertEquals(5, $result['a']);
        $this->assertEquals(0, $result['b']);
        $this->assertNull($result['result']);
        $this->assertEquals('Division by zero', $result['error']);
    }

    public function testCalculateInvalidOperation()
    {
        $result = $this->calculator->calculate('invalid', 1, 2);
        $this->assertFalse($result['ok']);
        $this->assertEquals('invalid', $result['operation']);
        $this->assertEquals(1, $result['a']);
        $this->assertEquals(2, $result['b']);
        $this->assertNull($result['result']);
        $this->assertStringContains('Invalid operation', $result['error']);
    }
}
