<?php

namespace Alhosam\FilamentMenuBuilder\Services;

use Illuminate\Support\Facades\Cache;

class MenuCacheManager
{
    public function version(string $locationKey): int
    {
        return (int) Cache::get($this->versionKey($locationKey), 1);
    }

    public function bumpLocation(string $locationKey): void
    {
        Cache::forever($this->versionKey($locationKey), $this->version($locationKey) + 1);
    }

    protected function versionKey(string $locationKey): string
    {
        return "filament-menu-builder:location-version:{$locationKey}";
    }
}
