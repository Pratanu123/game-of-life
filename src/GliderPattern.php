<?php

namespace App;

final class GliderPattern
{
    public function seed(Universe $universe): void
    {
        if ($universe->getHeight() < 3 || $universe->getWidth() < 3) {
            return;
        }

        // Center the 3x3 glider footprint as closely as the current board allows.
        $startingRow = max(0, intdiv($universe->getHeight() - 3, 2));
        $startingColumn = max(0, intdiv($universe->getWidth() - 3, 2));

        $universe->setCellState($startingRow + 0, $startingColumn + 1, true);
        $universe->setCellState($startingRow + 1, $startingColumn + 2, true);
        $universe->setCellState($startingRow + 2, $startingColumn + 0, true);
        $universe->setCellState($startingRow + 2, $startingColumn + 1, true);
        $universe->setCellState($startingRow + 2, $startingColumn + 2, true);
    }
}