<?php

namespace App;

final class Game
{
    private Universe $universe;
    private Rule $rule;
    private ConsoleRenderer $renderer;

    public function __construct()
    {
        $this->universe = new Universe();
        $this->rule = new Rule();
        $this->renderer = new ConsoleRenderer();
    }

    public function run(): void
    {
        $this->seedGlider();

        $this->renderer->render(0, $this->universe);

        for ($generation = 0; $generation < 5; $generation++) {
            $this->advance();
            $this->renderer->render($generation + 1, $this->universe);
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
}