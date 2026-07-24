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

        // Rendering stays outside the simulation loop so the game logic remains easy to follow.
        $this->renderer->render(0, $this->universe);

        for ($generation = 0; $generation < 5; $generation++) {
            $this->buildNextGeneration();
            $this->renderer->render($generation + 1, $this->universe);
        }
    }

    private function buildNextGeneration(): void
    {
        // A separate board is required so every cell is evaluated against the same generation.
        $nextGeneration = new Universe();
        $boardHeight = $this->universe->getHeight();
        $boardWidth = $this->universe->getWidth();

        for ($row = 0; $row < $boardHeight; $row++) {
            for ($column = 0; $column < $boardWidth; $column++) {
                $nextGeneration->setCellState(
                    $row,
                    $column,
                    $this->rule->nextState($this->universe, $row, $column)
                );
            }
        }

        $this->universe = $nextGeneration;
    }
}