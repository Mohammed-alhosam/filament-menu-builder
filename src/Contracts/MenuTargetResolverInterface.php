<?php

namespace Alhosam\FilamentMenuBuilder\Contracts;

use Alhosam\FilamentMenuBuilder\Models\MenuItem;

interface MenuTargetResolverInterface
{
    public function key(): string;

    public function resolve(MenuItem $item): ?string;
}
