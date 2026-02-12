<?php

namespace Php\Package\Tests;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

use function Php\Package\calculatorDistance;

class CalculDistantTest extends TestCase
{
    #[DataProvider('distanceProvider')]
    public function testCalculDistance(array $p1, array $p2, float $expected): void
    {
        $this->assertEqualsWithDelta($expected, calculatorDistance($p1, $p2), 0.001);
    }

    public static function distanceProvider(): array
    {
        return [
            'same points'       => [[1, 1], [1, 1], 0.0],
            'horizontal line'   => [[1, 1], [4, 1], 3.0],
            'vertical line'     => [[1, 1], [1, 5], 4.0],
            'diagonal (3-4-5)'  => [[0, 0], [3, 4], 5.0],
            'negative coords'   => [[-1, -1], [-4, -5], 5.0],
        ];
    }
}
