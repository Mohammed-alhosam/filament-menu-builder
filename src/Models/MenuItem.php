<?php

namespace Alhosam\FilamentMenuBuilder\Models;

use Alhosam\FilamentMenuBuilder\Concerns\HasLocalizedJsonAttributes;
use Alhosam\FilamentMenuBuilder\Enums\MenuDisplayMode;
use Alhosam\FilamentMenuBuilder\Enums\MenuItemType;
use Alhosam\FilamentMenuBuilder\Services\MenuCacheManager;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MenuItem extends Model
{
    use HasFactory;
    use HasLocalizedJsonAttributes;
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'menu_id',
        'parent_id',
        'title',
        'subtitle',
        'type',
        'display_mode',
        'target_type',
        'target_id',
        'target_route',
        'target_url',
        'query_key',
        'sort_order',
        'depth',
        'is_active',
        'is_clickable',
        'open_in_new_tab',
        'icon',
        'css_class',
        'badge',
        'visibility',
        'settings',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'subtitle' => 'array',
            'badge' => 'array',
            'visibility' => 'array',
            'settings' => 'array',
            'target_id' => 'integer',
            'sort_order' => 'integer',
            'depth' => 'integer',
            'is_active' => 'boolean',
            'is_clickable' => 'boolean',
            'open_in_new_tab' => 'boolean',
            'type' => MenuItemType::class,
            'display_mode' => MenuDisplayMode::class,
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $item): void {
            $item->uuid ??= (string) Str::uuid();
        });

        static::saving(function (self $item): void {
            $item->syncHierarchyState();
        });

        static::saved(function (self $item): void {
            if ($item->wasChanged(['depth', 'parent_id'])) {
                $item->syncDescendantDepths();
            }

            $item->invalidateLocationCaches();
        });

        static::deleted(function (self $item): void {
            $item->invalidateLocationCaches();
        });
    }

    public function getTable(): string
    {
        return (string) config('filament-menu-builder.tables.items', 'menu_builder_items');
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(config('filament-menu-builder.models.menu'));
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    public function activeChildren(): HasMany
    {
        return $this->children()->where('is_active', true);
    }

    public function displayTitle(?string $locale = null): string
    {
        return $this->resolveLocalizedValue($this->title, $locale, 'ar');
    }

    public function displaySubtitle(?string $locale = null): string
    {
        return $this->resolveLocalizedValue($this->subtitle, $locale, 'ar');
    }

    public function displayBadge(?string $locale = null): string
    {
        return $this->resolveLocalizedValue($this->badge, $locale, 'ar');
    }

    public function resolvedTarget(): string
    {
        return $this->target_url
            ?? $this->target_route
            ?? '#';
    }

    public function isContainer(): bool
    {
        return in_array($this->type, [
            MenuItemType::Group,
            MenuItemType::MegaMenu,
            MenuItemType::MegaColumn,
        ], true);
    }

    public function descendantIds(): array
    {
        $pendingParentIds = [$this->getKey()];
        $descendantIds = [];

        while ($pendingParentIds !== []) {
            $children = self::query()
                ->whereIn('parent_id', $pendingParentIds)
                ->pluck($this->getKeyName())
                ->map(fn ($id): int => (int) $id)
                ->all();

            if ($children === []) {
                break;
            }

            $descendantIds = [...$descendantIds, ...$children];
            $pendingParentIds = $children;
        }

        return array_values(array_unique($descendantIds));
    }

    public function syncHierarchyState(): void
    {
        $parent = $this->parent_id
            ? self::query()->find($this->parent_id)
            : null;

        if (! $parent) {
            $this->depth = 0;

            return;
        }

        if ($this->exists && $parent->is($this)) {
            throw ValidationException::withMessages([
                'parent_id' => 'A menu item cannot be its own parent.',
            ]);
        }

        if ((int) $parent->menu_id !== (int) $this->menu_id) {
            throw ValidationException::withMessages([
                'parent_id' => 'A parent item must belong to the same menu.',
            ]);
        }

        if ($this->exists && in_array($parent->getKey(), $this->descendantIds(), true)) {
            throw ValidationException::withMessages([
                'parent_id' => 'A menu item cannot be moved under one of its descendants.',
            ]);
        }

        $newDepth = (int) $parent->depth + 1;
        $maxDepth = (int) ($this->menu()->withoutGlobalScopes()->value('max_depth')
            ?: config('filament-menu-builder.defaults.max_depth', 4));

        if ($newDepth >= $maxDepth) {
            throw ValidationException::withMessages([
                'parent_id' => 'The selected parent exceeds the maximum menu depth.',
            ]);
        }

        $this->depth = $newDepth;
    }

    public function syncDescendantDepths(): void
    {
        foreach ($this->children()->get() as $child) {
            $expectedDepth = $this->depth + 1;

            if ($child->depth !== $expectedDepth) {
                $child->forceFill(['depth' => $expectedDepth])->saveQuietly();
            }

            $child->syncDescendantDepths();
        }
    }

    protected function invalidateLocationCaches(): void
    {
        $this->locationKeysForInvalidation()
            ->each(fn (string $key): null => app(MenuCacheManager::class)->bumpLocation($key));
    }

    protected function locationKeysForInvalidation(): Collection
    {
        return Menu::query()
            ->whereIn('id', array_filter([
                $this->menu_id,
                $this->getOriginal('menu_id'),
            ]))
            ->with('location')
            ->get()
            ->pluck('location.key')
            ->filter()
            ->unique()
            ->values();
    }
}
