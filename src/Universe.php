<?php

namespace App;

final class Universe
{
    private const WIDTH = 3;
    private const HEIGHT = 4;

    /**
     * @var array<int, array<int, Cell>>
     */
    private array $cells = [];

    public function __construct()
    {
        for ($row = 0; $row < self::HEIGHT; $row++) {
            for ($column = 0; $column < self::WIDTH; $column++) {
                $this->cells[$row][$column] = new Cell();
            }
        }
    }

    public function getCell(int $row, int $column): Cell
    {
        return $this->cells[$row][$column];
    }

    public function getWidth(): int
    {
        return self::WIDTH;
    }

    public function getHeight(): int
    {
        return self::HEIGHT;
    }

    public function setCellState(int $row, int $column, bool $alive): void
    {
        $this->cells[$row][$column]->setAlive($alive);
    }

    /**
     * @return array<int, Cell>
     */
    public function getNeighbours(int $row, int $column): array
    {
        $neighbours = [];

        for ($rowOffset = -1; $rowOffset <= 1; $rowOffset++) {
            for ($columnOffset = -1; $columnOffset <= 1; $columnOffset++) {
                if ($rowOffset === 0 && $columnOffset === 0) {
                    continue;
                }

                $neighbourRow = $row + $rowOffset;
                $neighbourColumn = $column + $columnOffset;

                if (!$this->isWithinBounds($neighbourRow, $neighbourColumn)) {
                    continue;
                }

                $neighbours[] = $this->cells[$neighbourRow][$neighbourColumn];
            }
        }

        return $neighbours;
    }

    private function isWithinBounds(int $row, int $column): bool
    {
        return $row >= 0 && $row < self::HEIGHT && $column >= 0 && $column < self::WIDTH;
    }
}