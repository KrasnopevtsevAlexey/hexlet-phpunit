<?php

namespace Php\Package;

function reverseString(string $string): string
{
    return implode(array_reverse(str_split($string)));
}
