<?php

namespace App;

final class ConsoleRenderer
{
    public function render(int $generationNumber, Universe $universe): void
    {
        $boardHeight = $universe->getHeight();
        $boardWidth = $universe->getWidth();

        echo 'Generation ' . $generationNumber . PHP_EOL;
        echo '[' . PHP_EOL;

        for ($row = 0; $row < $boardHeight; $row++) {
            $rowValues = [];

            for ($column = 0; $column < $boardWidth; $column++) {
                $rowValues[] = $universe->getCell($row, $column)->isAlive() ? 'O' : '1';
            }

            $suffix = $row === $boardHeight - 1 ? '' : ',';
            echo '  [' . implode(', ', $rowValues) . ']' . $suffix . PHP_EOL;
        }

        echo ']' . PHP_EOL . PHP_EOL;
    }
}