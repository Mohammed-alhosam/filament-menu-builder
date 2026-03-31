<?php

namespace Alhosam\FilamentMenuBuilder\Services;

use Alhosam\FilamentMenuBuilder\Models\MenuItem;
use Illuminate\Support\Collection;

class MenuTreeService
{
    public function buildTree(iterable $items): Collection
    {
        $collection = collect($items)->keyBy('id');

        $collection->each(function (MenuItem $item): void {
            $item->setRelation('children', collect());
        });

        $roots = collect();

        $collection->each(function (MenuItem $item) use ($collection, $roots): void {
            if (! $item->parent_id || ! $collection->has($item->parent_id)) {
                $roots->push($item);

                return;
            }

            $parent = $collection->get($item->parent_id);
            $parent->children->push($item);
        });

        return $roots
            ->sortBy('sort_order')
            ->values();
    }
}
