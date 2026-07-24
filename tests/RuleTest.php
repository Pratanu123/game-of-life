<?php

declare(strict_types=1);

namespace App\Tests;

use App\Rule;
use App\Universe;
use PHPUnit\Framework\TestCase;

final class RuleTest extends TestCase
{
    public function testUnderpopulationKillsALiveCell(): void
    {
        // Arrange
        $universe = $this->createUniverseWithLiveCells([[1, 1], [1, 2]]);
        $rule = new Rule();

        // Act
        $nextState = $rule->nextState($universe, 1, 1);

        // Assert
        $this->assertFalse($nextState);
    }

    public function testSurvivalKeepsALiveCellAliveWithTwoNeighbours(): void
    {
        // Arrange
        $universe = $this->createUniverseWithLiveCells([[1, 1], [1, 2], [2, 1]]);
        $rule = new Rule();

        // Act
        $nextState = $rule->nextState($universe, 1, 1);

        // Assert
        $this->assertTrue($nextState);
    }

    public function testOverpopulationKillsALiveCell(): void
    {
        // Arrange
        $universe = $this->createUniverseWithLiveCells([[1, 1], [0, 1], [1, 2], [2, 1], [2, 2]]);
        $rule = new Rule();

        // Act
        $nextState = $rule->nextState($universe, 1, 1);

        // Assert
        $this->assertFalse($nextState);
    }

    public function testReproductionCreatesALiveCellFromThreeNeighbours(): void
    {
        // Arrange
        $universe = $this->createUniverseWithLiveCells([[0, 1], [1, 2], [2, 1]]);
        $rule = new Rule();

        // Act
        $nextState = $rule->nextState($universe, 1, 1);

        // Assert
        $this->assertTrue($nextState);
    }

    /**
     * @param array<int, array{0:int,1:int}> $coordinates
     */
    private function createUniverseWithLiveCells(array $coordinates): Universe
    {
        $universe = new Universe();

        foreach ($coordinates as [$row, $column]) {
            $universe->setCellState($row, $column, true);
        }

        return $universe;
    }
}