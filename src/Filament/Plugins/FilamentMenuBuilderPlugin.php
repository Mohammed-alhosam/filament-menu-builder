<?php

namespace Alhosam\FilamentMenuBuilder\Filament\Plugins;

use Alhosam\FilamentMenuBuilder\Filament\Resources\MenuLocations\MenuLocationResource;
use Alhosam\FilamentMenuBuilder\Filament\Resources\Menus\MenuResource;
use Filament\Contracts\Plugin;
use Filament\Panel;

class FilamentMenuBuilderPlugin implements Plugin
{
    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'filament-menu-builder';
    }

    public function register(Panel $panel): void
    {
        $panel->resources([
            MenuLocationResource::class,
            MenuResource::class,
        ]);
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
