<?php

namespace App;

final class Game
{
    private Universe $universe;
    private Rule $rule;

    public function __construct()
    {
        $this->universe = new Universe();
        $this->rule = new Rule();
    }

    public function run(): void
    {
        $this->seedGlider();

        $this->printBoard('Original Array');

        for ($generation = 0; $generation < 5; $generation++) {
            $this->advance();
            $this->printBoard('Changed Array');
        }
    }

    private function seedGlider(): void
    {
        if ($this->universe->getHeight() < 3 || $this->universe->getWidth() < 3) {
            return;
        }

        $this->universe->setCellState(0, 1, true);
        $this->universe->setCellState(1, 2, true);
        $this->universe->setCellState(2, 0, true);
        $this->universe->setCellState(2, 1, true);
        $this->universe->setCellState(2, 2, true);
    }

    private function advance(): void
    {
        $nextUniverse = new Universe();
        $height = $this->universe->getHeight();
        $width = $this->universe->getWidth();

        for ($row = 0; $row < $height; $row++) {
            for ($column = 0; $column < $width; $column++) {
                $nextUniverse->setCellState(
                    $row,
                    $column,
                    $this->rule->nextState($this->universe, $row, $column)
                );
            }
        }

        $this->universe = $nextUniverse;
    }

    private function printBoard(string $label): void
    {
        $height = $this->universe->getHeight();
        $width = $this->universe->getWidth();

        echo $label . PHP_EOL;
        echo '[' . PHP_EOL;

        for ($row = 0; $row < $height; $row++) {
            $values = [];

            for ($column = 0; $column < $width; $column++) {
                $values[] = $this->universe->getCell($row, $column)->isAlive() ? '1' : '0';
            }

            $suffix = $row === $height - 1 ? '' : ',';
            echo '  [' . implode(', ', $values) . ']' . $suffix . PHP_EOL;
        }

        echo ']' . PHP_EOL . PHP_EOL;
    }
}