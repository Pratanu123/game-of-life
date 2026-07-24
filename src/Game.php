<?php

namespace App;
use App\Universe;

final class Game
{
    private Universe $universe;

    public function __construct()
    {
        $this->universe = new Universe();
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
                $cell = $this->universe->getCell($row, $column);
                $aliveNeighbours = $this->countAliveNeighbours($row, $column);

                $nextState = $cell->isAlive()
                    ? $aliveNeighbours === 2 || $aliveNeighbours === 3
                    : $aliveNeighbours === 3;

                $nextUniverse->setCellState($row, $column, $nextState);
            }
        }

        $this->universe = $nextUniverse;
    }

    private function countAliveNeighbours(int $row, int $column): int
    {
        $aliveCount = 0;

        foreach ($this->universe->getNeighbours($row, $column) as $neighbour) {
            if ($neighbour->isAlive()) {
                $aliveCount++;
            }
        }

        return $aliveCount;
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