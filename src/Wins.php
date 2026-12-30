<?php

namespace Garak\Bridge;

/**
 * Represent the number of wins of the two couples of players.
 */
final readonly class Wins
{
    public function __construct(
        private int $northSouth = 0,
        private int $eastWest = 0,
    ) {
    }

    #[\NoDiscard]
    public function northWins(): self
    {
        return $this->southWins();
    }

    #[\NoDiscard]
    public function southWins(): self
    {
        return new self($this->northSouth + 1, $this->eastWest);
    }

    #[\NoDiscard]
    public function westWins(): self
    {
        return $this->eastWins();
    }

    #[\NoDiscard]
    public function eastWins(): self
    {
        return new self($this->northSouth, $this->eastWest + 1);
    }

    public function getNorthSouth(): int
    {
        return $this->northSouth;
    }

    public function getEastWest(): int
    {
        return $this->eastWest;
    }
}
