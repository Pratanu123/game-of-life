<?php

declare(strict_types=1);

namespace App\Tests;

use App\Universe;
use PHPUnit\Framework\TestCase;

final class UniverseTest extends TestCase
{
    public function testUniverseInitializesTheExpectedBoardSize(): void
    {
        // Arrange
        $universe = new Universe();

        // Act
        $width = $universe->getWidth();
        $height = $universe->getHeight();

        // Assert
        $this->assertSame(3, $width);
        $this->assertSame(4, $height);
    }

    public function testUniverseInitializesAllCellsAsDead(): void
    {
        // Arrange
        $universe = new Universe();

        // Act / Assert
        for ($row = 0; $row < $universe->getHeight(); $row++) {
            for ($column = 0; $column < $universe->getWidth(); $column++) {
                $this->assertFalse($universe->getCell($row, $column)->isAlive());
            }
        }
    }
}