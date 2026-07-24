# Conway's Game of Life

## Project Overview

This repository contains a small PHP implementation of Conway's Game of Life.
It models the board as a universe of cells, applies Conway's rules generation by generation, seeds a standard glider, and renders the result to the console.

The project is intentionally simple and structured like a realistic take-home assignment: small classes, limited abstraction, and enough test coverage to protect the core rules.

## Architecture Overview

The application uses a small set of focused classes:

- `Cell` stores the alive or dead state for a single position.
- `Universe` owns the fixed-size board and provides access to cells.
- `Rule` is a stateless service that counts live neighbours and determines the next state for a cell.
- `GliderPattern` seeds a standard glider into the current universe.
- `ConsoleRenderer` prints each generation to the console.
- `Game` coordinates seeding, advancing generations, and rendering output.

The main flow is:

1. Build a universe.
2. Seed the glider.
3. Render generation `0`.
4. Compute each next generation using a temporary universe.
5. Render the updated board after each step.

## Folder Structure

```text
.
├── composer.json
├── composer.lock
├── index.php
├── phpunit.xml.dist
├── README.md
├── src
│   ├── Cell.php
│   ├── ConsoleRenderer.php
│   ├── Game.php
│   ├── GliderPattern.php
│   ├── Rule.php
│   └── Universe.php
└── tests
		├── GliderPatternTest.php
		├── RuleTest.php
		└── UniverseTest.php
```

## Installation

Requirements:

- PHP 8.0 or higher
- Composer

Install dependencies with:

```bash
composer install
```

## How to Run

Run the simulation from the command line:

```bash
php index.php
```

Run the test suite with:

```bash
vendor/bin/phpunit
```

## Example Console Output

Example output from the current implementation:

```text
Generation 0
[
	[1, O, 1],
	[1, 1, O],
	[O, O, O],
	[1, 1, 1]
]

Generation 1
[
	[1, 1, 1],
	[O, 1, O],
	[1, O, O],
	[1, O, 1]
]
```

## Design Decisions

- The board is represented with explicit `Cell` objects to keep state handling simple and readable.
- `Rule` is stateless so the same logic can be reused for every cell without carrying generation-specific state.
- The next generation is written into a temporary universe so births and deaths happen simultaneously, which matches Conway's rules.
- Rendering is separated from `Game` so simulation code is not mixed with console output.
- A concrete `GliderPattern` class was chosen instead of a pattern hierarchy to keep the assignment focused.

## Assumptions

- The current board size is fixed in `Universe`.
- The universe uses finite boundaries; cells outside the board are treated as non-existent.
- The simulation currently renders generation `0` and then five additional generations.
- The application is a CLI program, not a web application.
- A glider is only seeded when the board is at least `3 x 3`.

## Future Enhancements

- Configurable board size instead of fixed dimensions in `Universe`.
- Additional Conway patterns beyond the glider.
- Reading patterns from files.
- Alternate rule sets.
- Infinite or toroidal boards.
- Web UI.
- Performance improvements for larger universes.
