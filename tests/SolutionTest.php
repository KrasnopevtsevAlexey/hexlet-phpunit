<?php
namespace App\Tests;

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Solution.php';
use function App\reverseString;

class SolutionTest extends TestCase
{
    /**
     * В PHPUnit принято использовать метод-хелпер для получения пути к фикстурам
     */
    private function getFixturePath(string $fileName): string
    {
        return __DIR__ . '/fixtures/' . $fileName;
    }

    public function testReverseStringWithLongText(): void
    {
        // 1. Загружаем входные данные из фикстуры
        $input = file_get_contents($this->getFixturePath('before.txt'));
        
        // 2. Загружаем ожидаемый результат из фикстуры
        // Используем trim(), так как редакторы часто добавляют лишний перевод строки в конец файла
        $expected = trim(file_get_contents($this->getFixturePath('after.txt')));
        
        // 3. Вызываем тестируемую функцию
        $actual = reverseString($input);
        
        // 4. Проверяем результат (тоже с trim для надежности)
        $this->assertEquals($expected, trim($actual));
    }

    public function testReverseEmptyString(): void
    {
        // Простой случай для проверки пустой строки
        $this->assertEquals('', reverseString(''));
    }
}
