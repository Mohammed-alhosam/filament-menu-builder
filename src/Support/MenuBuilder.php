<?php

namespace Alhosam\FilamentMenuBuilder\Support;

use Alhosam\FilamentMenuBuilder\Services\MenuSourceRegistry;
use Alhosam\FilamentMenuBuilder\Services\MenuTargetResolverRegistry;

class MenuBuilder
{
    public static function registerSource(string $key, string $source): void
    {
        app(MenuSourceRegistry::class)->register($key, $source);
    }

    public static function registerTargetResolver(string $key, string $resolver): void
    {
        app(MenuTargetResolverRegistry::class)->register($key, $resolver);
    }
}
