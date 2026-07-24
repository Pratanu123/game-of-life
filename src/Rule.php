<?php

namespace App;

final class Rule
{
    public function nextState(Universe $universe, int $row, int $column): bool
    {
        $cell = $universe->getCell($row, $column);
        $liveNeighbours = $this->countLiveNeighbours($universe, $row, $column);

        if ($cell->isAlive()) {
            return $liveNeighbours === 2 || $liveNeighbours === 3;
        }

        return $liveNeighbours === 3;
    }

    private function countLiveNeighbours(Universe $universe, int $row, int $column): int
    {
        $liveNeighbours = 0;

        for ($rowOffset = -1; $rowOffset <= 1; $rowOffset++) {
            for ($columnOffset = -1; $columnOffset <= 1; $columnOffset++) {
                if ($rowOffset === 0 && $columnOffset === 0) {
                    continue;
                }

                $neighbourRow = $row + $rowOffset;
                $neighbourColumn = $column + $columnOffset;

                if (!$this->isWithinBounds($universe, $neighbourRow, $neighbourColumn)) {
                    continue;
                }

                if ($universe->getCell($neighbourRow, $neighbourColumn)->isAlive()) {
                    $liveNeighbours++;
                }
            }
        }

        return $liveNeighbours;
    }

    private function isWithinBounds(Universe $universe, int $row, int $column): bool
    {
        return $row >= 0 && $row < $universe->getHeight() && $column >= 0 && $column < $universe->getWidth();
    }
}