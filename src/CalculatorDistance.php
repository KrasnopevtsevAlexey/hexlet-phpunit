<?php
namespace App;

function CalculatorDistance($a, $b)
{
$x = $b[0] - $a[0];
$y = $b[1] - $a[1];

return sqrt($x**2 + $y**2);
}
