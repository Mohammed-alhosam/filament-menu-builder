<?php

namespace Alhosam\FilamentMenuBuilder\Contracts;

use Alhosam\FilamentMenuBuilder\Models\MenuItem;

interface MenuSourceInterface
{
    public function key(): string;

    public function label(): string;

    /**
     * @return array<int, array<string, mixed>>
     */
    public function resolve(MenuItem $item, string $locale): array;
}
