<?php

namespace Alhosam\FilamentMenuBuilder\Models;

use Alhosam\FilamentMenuBuilder\Concerns\HasLocalizedJsonAttributes;
use Alhosam\FilamentMenuBuilder\Services\MenuCacheManager;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuLocation extends Model
{
    use HasFactory;
    use HasLocalizedJsonAttributes;

    protected $fillable = [
        'key',
        'name',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'description' => 'array',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (self $location): void {
            app(MenuCacheManager::class)->bumpLocation($location->key);
        });

        static::deleted(function (self $location): void {
            app(MenuCacheManager::class)->bumpLocation($location->key);
        });
    }

    public function getTable(): string
    {
        return (string) config('filament-menu-builder.tables.locations', 'menu_builder_locations');
    }

    public function menus(): HasMany
    {
        return $this->hasMany(config('filament-menu-builder.models.menu'));
    }

    public function displayName(?string $locale = null): string
    {
        return $this->resolveLocalizedValue($this->name, $locale, 'ar');
    }
}
