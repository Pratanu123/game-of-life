<?php

namespace App;

final class Rule
{
    // The rule object stays stateless so one instance can be reused for every cell.
    public function nextState(Universe $universe, int $row, int $column): bool
    {
        $cell = $universe->getCell($row, $column);
        $liveNeighbourCount = $this->countLiveNeighbours($universe, $row, $column);

        if ($cell->isAlive()) {
            return $liveNeighbourCount === 2 || $liveNeighbourCount === 3;
        }

        return $liveNeighbourCount === 3;
    }

    private function countLiveNeighbours(Universe $universe, int $row, int $column): int
    {
        $liveNeighbourCount = 0;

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
                    $liveNeighbourCount++;
                }
            }
        }

        return $liveNeighbourCount;
    }

    private function isWithinBounds(Universe $universe, int $row, int $column): bool
    {
        return $row >= 0 && $row < $universe->getHeight() && $column >= 0 && $column < $universe->getWidth();
    }
}