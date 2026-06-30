<?php

declare(strict_types=1);

namespace App\DTO;

class GridRow
{
    /** @param int[] $correctColumns */
    public function __construct(
        public readonly string $label,
        public readonly array $correctColumns = [],
    ) {}
}
