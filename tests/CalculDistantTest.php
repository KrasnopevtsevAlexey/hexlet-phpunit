<?php
namespace App\Tests;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
require_once __DIR__ . '/../src/CalculatorDistance.php';
use function App\CalculatorDistance;

class CalculDistantTest extends TestCase
{

#[DataProvider('distanceProvider')]
public function testCalculDistance(array $p1, array $p2, float $expected)
{
$this->assertEqualsWithDelta($expected, CalculatorDistance($p1, $p2), 0.001);
}

public static function distanceProvider(): array
{
    return[
'same points'       => [[1, 1], [1, 1], 0.0],
            'horizontal line'   => [[1, 1], [4, 1], 3.0],
            'vertical line'     => [[1, 1], [1, 5], 4.0],
            'diagonal (3-4-5)'  => [[0, 0], [3, 4], 5.0],
            'negative coords'   => [[-1, -1], [-4, -5], 5.0],
];
}
}
