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
        // The board is fixed in size for this assignment, so the storage is built up front.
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
}