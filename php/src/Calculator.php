<?php

namespace App;

/**
 * Calculator class for mathematical operations
 */
class Calculator
{
    public function add(float $a, float $b): float
    {
        return $a + $b;
    }

    public function subtract(float $a, float $b): float
    {
        return $a - $b;
    }

    public function multiply(float $a, float $b): float
    {
        return $a * $b;
    }

    public function divide(float $a, float $b): float
    {
        if ($b == 0) {
            throw new \InvalidArgumentException('Division by zero');
        }
        return $a / $b;
    }

    public function power(float $a, float $b): float
    {
        return pow($a, $b);
    }

    public function sqrt(float $a): float
    {
        if ($a < 0) {
            throw new \InvalidArgumentException('Cannot calculate square root of negative number');
        }
        return sqrt($a);
    }

    public function calculate(string $operation, float $a, float $b = 0): array
    {
        try {
            $result = match ($operation) {
                'add' => $this->add($a, $b),
                'subtract' => $this->subtract($a, $b),
                'multiply' => $this->multiply($a, $b),
                'divide' => $this->divide($a, $b),
                'power' => $this->power($a, $b),
                'sqrt' => $this->sqrt($a),
                default => throw new \InvalidArgumentException("Invalid operation: $operation")
            };

            return [
                'ok' => true,
                'operation' => $operation,
                'a' => $a,
                'b' => $b,
                'result' => $result,
                'error' => null
            ];
        } catch (\Exception $e) {
            return [
                'ok' => false,
                'operation' => $operation,
                'a' => $a,
                'b' => $b,
                'result' => null,
                'error' => $e->getMessage()
            ];
        }
    }
}
