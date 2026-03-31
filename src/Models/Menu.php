<?php

namespace Alhosam\FilamentMenuBuilder\Models;

use Alhosam\FilamentMenuBuilder\Concerns\HasLocalizedJsonAttributes;
use Alhosam\FilamentMenuBuilder\Services\MenuCacheManager;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Menu extends Model
{
    use HasFactory;
    use HasLocalizedJsonAttributes;

    protected $fillable = [
        'uuid',
        'menu_location_id',
        'name',
        'slug',
        'description',
        'is_active',
        'is_system',
        'max_depth',
        'settings',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'description' => 'array',
            'is_active' => 'boolean',
            'is_system' => 'boolean',
            'max_depth' => 'integer',
            'settings' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $menu): void {
            $menu->uuid ??= (string) Str::uuid();
        });

        static::saved(function (self $menu): void {
            $menu->enforceSingleActiveMenuPerLocation();
            $menu->invalidateLocationCaches();
        });

        static::deleted(function (self $menu): void {
            $menu->invalidateLocationCaches();
        });
    }

    public function getTable(): string
    {
        return (string) config('filament-menu-builder.tables.menus', 'menu_builder_menus');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(config('filament-menu-builder.models.location'), 'menu_location_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(config('filament-menu-builder.models.item'))->orderBy('sort_order');
    }

    public function rootItems(): HasMany
    {
        return $this->items()->whereNull('parent_id');
    }

    public function activeItems(): HasMany
    {
        return $this->items()->where('is_active', true);
    }

    public function displayName(?string $locale = null): string
    {
        return $this->resolveLocalizedValue($this->name, $locale, 'ar');
    }

    protected function enforceSingleActiveMenuPerLocation(): void
    {
        if (! config('filament-menu-builder.defaults.active_location_per_key', true)) {
            return;
        }

        if (! $this->is_active || blank($this->menu_location_id)) {
            return;
        }

        static::query()
            ->where('menu_location_id', $this->menu_location_id)
            ->whereKeyNot($this->getKey())
            ->where('is_active', true)
            ->get()
            ->each(fn (self $menu): bool => $menu->forceFill(['is_active' => false])->saveQuietly());
    }

    protected function invalidateLocationCaches(): void
    {
        $this->locationKeysForInvalidation()
            ->each(fn (string $key): null => app(MenuCacheManager::class)->bumpLocation($key));
    }

    protected function locationKeysForInvalidation(): Collection
    {
        return MenuLocation::query()
            ->whereIn('id', array_filter([
                $this->menu_location_id,
                $this->getOriginal('menu_location_id'),
            ]))
            ->pluck('key')
            ->filter()
            ->unique()
            ->values();
    }
}
