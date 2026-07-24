<?php

declare(strict_types=1);

namespace App\Tests;

use App\GliderPattern;
use App\Universe;
use PHPUnit\Framework\TestCase;

final class GliderPatternTest extends TestCase
{
    public function testGliderPatternPlacesTheExpectedCellsNearTheCenter(): void
    {
        // Arrange
        $universe = new Universe();
        $pattern = new GliderPattern();

        // Act
        $pattern->seed($universe);

        // Assert
        $this->assertFalse($universe->getCell(0, 0)->isAlive());
        $this->assertTrue($universe->getCell(0, 1)->isAlive());
        $this->assertFalse($universe->getCell(0, 2)->isAlive());
        $this->assertFalse($universe->getCell(1, 0)->isAlive());
        $this->assertFalse($universe->getCell(1, 1)->isAlive());
        $this->assertTrue($universe->getCell(1, 2)->isAlive());
        $this->assertTrue($universe->getCell(2, 0)->isAlive());
        $this->assertTrue($universe->getCell(2, 1)->isAlive());
        $this->assertTrue($universe->getCell(2, 2)->isAlive());
    }
}