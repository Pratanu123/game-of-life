<?php

namespace App;

final class GliderPattern
{
    public function seed(Universe $universe): void
    {
        if ($universe->getHeight() < 3 || $universe->getWidth() < 3) {
            return;
        }

        $rowOffset = max(0, intdiv($universe->getHeight() - 3, 2));
        $columnOffset = max(0, intdiv($universe->getWidth() - 3, 2));

        $universe->setCellState($rowOffset + 0, $columnOffset + 1, true);
        $universe->setCellState($rowOffset + 1, $columnOffset + 2, true);
        $universe->setCellState($rowOffset + 2, $columnOffset + 0, true);
        $universe->setCellState($rowOffset + 2, $columnOffset + 1, true);
        $universe->setCellState($rowOffset + 2, $columnOffset + 2, true);
    }
}