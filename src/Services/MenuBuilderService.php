<?php

namespace Alhosam\FilamentMenuBuilder\Services;

use Alhosam\FilamentMenuBuilder\Models\Menu;
use Alhosam\FilamentMenuBuilder\Models\MenuItem;
use Alhosam\FilamentMenuBuilder\Models\MenuLocation;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class MenuBuilderService
{
    public function __construct(
        protected MenuTreeService $tree,
        protected MenuUrlResolver $urlResolver,
        protected MenuActiveStateResolver $activeStateResolver,
        protected MenuCacheManager $cacheManager,
        protected MenuVisibilityEvaluator $visibilityEvaluator,
        protected MenuSourceRegistry $sourceRegistry,
    ) {}

    public function buildForLocation(string $locationKey, ?string $locale = null, ?string $variant = 'default'): array
    {
        $locale ??= app()->getLocale();
        $version = $this->cacheManager->version($locationKey);

        $cacheKey = sprintf('filament-menu-builder:%s:%s:%s:%d', $locationKey, $locale, $variant ?? 'default', $version);

        $rawTree = config('filament-menu-builder.defaults.cache_enabled', true)
            ? Cache::remember($cacheKey, (int) config('filament-menu-builder.defaults.cache_ttl', 3600), fn (): array => $this->buildRawTree($locationKey, $locale))
            : $this->buildRawTree($locationKey, $locale);

        return $this->markActiveState($rawTree);
    }

    public function buildForMenu(Menu $menu, ?string $locale = null, ?string $variant = 'preview'): array
    {
        $locale ??= app()->getLocale();

        $menu->loadMissing([
            'items' => fn ($query) => $query
                ->where('is_active', true)
                ->orderBy('sort_order'),
        ]);

        $tree = $this->tree->buildTree($menu->items);

        return $this->markActiveState($this->transformNodes($tree, $locale));
    }

    protected function buildRawTree(string $locationKey, string $locale): array
    {
        $location = MenuLocation::query()
            ->where('key', $locationKey)
            ->where('is_active', true)
            ->first();

        if (! $location) {
            return [];
        }

        $menu = Menu::query()
            ->whereBelongsTo($location, 'location')
            ->where('is_active', true)
            ->with(['items' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')])
            ->latest('id')
            ->first();

        if (! $menu) {
            return [];
        }

        $tree = $this->tree->buildTree($menu->items);

        return $this->transformNodes($tree, $locale);
    }

    protected function transformNodes(Collection $nodes, string $locale): array
    {
        return $nodes
            ->filter(fn (MenuItem $item): bool => $this->visibilityEvaluator->isVisible($item, $locale))
            ->map(function (MenuItem $item) use ($locale): array {
                $children = $this->resolveChildren($item, $locale);
                $url = $this->urlResolver->resolve($item);

                return [
                    'id' => $item->getKey(),
                    'title' => $item->displayTitle($locale),
                    'subtitle' => $item->displaySubtitle($locale),
                    'url' => $url,
                    'type' => $item->type?->value,
                    'display_mode' => $item->display_mode?->value,
                    'icon' => $item->icon,
                    'css_class' => $item->css_class,
                    'badge' => $item->displayBadge($locale),
                    'settings' => $item->settings ?? [],
                    'open_in_new_tab' => $item->open_in_new_tab,
                    'is_clickable' => $item->is_clickable,
                    'depth' => $item->depth,
                    'children' => $children,
                    'is_active' => false,
                    'is_current' => false,
                    'has_children' => filled($children),
                ];
            })
            ->values()
            ->all();
    }

    protected function resolveChildren(MenuItem $item, string $locale): array
    {
        if ($item->type->value === 'dynamic_collection') {
            return $this->normalizeResolvedChildren(
                $this->sourceRegistry->resolve($item, $locale),
            );
        }

        return $this->transformNodes($item->children, $locale);
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array<string, mixed>>
     */
    protected function normalizeResolvedChildren(array $items): array
    {
        return collect($items)
            ->map(fn (array $item): array => array_merge([
                'id' => null,
                'title' => '',
                'subtitle' => '',
                'url' => '#',
                'type' => 'dynamic_resolved',
                'display_mode' => 'link',
                'icon' => null,
                'css_class' => null,
                'badge' => '',
                'settings' => [],
                'open_in_new_tab' => false,
                'is_clickable' => true,
                'depth' => 1,
                'children' => [],
                'is_active' => false,
                'is_current' => false,
                'has_children' => false,
            ], $item))
            ->all();
    }

    protected function markActiveState(array $nodes): array
    {
        return array_map(function (array $node): array {
            $children = $this->markActiveState($node['children']);
            $isCurrent = $this->activeStateResolver->isActive($node['url']);
            $childActive = collect($children)->contains(fn (array $child): bool => $child['is_active']);

            $node['children'] = $children;
            $node['is_current'] = $isCurrent;
            $node['is_active'] = $isCurrent || $childActive;

            return $node;
        }, $nodes);
    }
}
