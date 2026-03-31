<?php

namespace Alhosam\FilamentMenuBuilder\Services;

use Alhosam\FilamentMenuBuilder\Enums\MenuItemType;
use Alhosam\FilamentMenuBuilder\Models\MenuItem;
use Illuminate\Support\Facades\Route;

class MenuUrlResolver
{
    public function __construct(
        protected MenuTargetResolverRegistry $targetResolvers,
    ) {}

    public function resolve(MenuItem $item): string
    {
        if (! $item->is_clickable || $item->isContainer()) {
            return '#';
        }

        if ($item->type === MenuItemType::Route && filled($item->target_route)) {
            $parameters = (array) ($item->settings['route_parameters'] ?? []);

            return Route::has($item->target_route)
                ? route($item->target_route, $parameters)
                : '#';
        }

        if ($item->type === MenuItemType::Model) {
            return $this->targetResolvers->resolve($item) ?? '#';
        }

        return $item->target_url
            ?? '#';
    }
}
