<?php

namespace App;

final class ConsoleRenderer
{
    public function render(int $generation, Universe $universe): void
    {
        $height = $universe->getHeight();
        $width = $universe->getWidth();

        echo 'Generation ' . $generation . PHP_EOL;
        echo '[' . PHP_EOL;

        for ($row = 0; $row < $height; $row++) {
            $values = [];

            for ($column = 0; $column < $width; $column++) {
                $values[] = $universe->getCell($row, $column)->isAlive() ? 'O' : '.';
            }

            $suffix = $row === $height - 1 ? '' : ',';
            echo '  [' . implode(', ', $values) . ']' . $suffix . PHP_EOL;
        }

        echo ']' . PHP_EOL . PHP_EOL;
    }
}