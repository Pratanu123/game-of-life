<?php

namespace App;

final class Game
{
    private Universe $universe;
    private Rule $rule;
    private ConsoleRenderer $renderer;
    private GliderPattern $gliderPattern;

    public function __construct()
    {
        $this->universe = new Universe();
        $this->rule = new Rule();
        $this->renderer = new ConsoleRenderer();
        $this->gliderPattern = new GliderPattern();
    }

    public function run(): void
    {
        $this->gliderPattern->seed($this->universe);

        $this->renderer->render(0, $this->universe);

        for ($generation = 0; $generation < 5; $generation++) {
            $this->advance();
            $this->renderer->render($generation + 1, $this->universe);
        }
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