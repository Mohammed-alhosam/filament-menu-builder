<?php

namespace Alhosam\FilamentMenuBuilder\Services;

use Alhosam\FilamentMenuBuilder\Contracts\MenuSourceInterface;
use Alhosam\FilamentMenuBuilder\Models\MenuItem;
use InvalidArgumentException;

class MenuSourceRegistry
{
    /** @var array<string, class-string<MenuSourceInterface>> */
    protected array $sources = [];

    /**
     * @param  class-string<MenuSourceInterface>  $source
     */
    public function register(string $key, string $source): void
    {
        $this->sources[$key] = $source;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function resolve(MenuItem $item, string $locale): array
    {
        $sourceKey = $item->settings['source'] ?? null;

        if (! $sourceKey || ! isset($this->sources[$sourceKey])) {
            return [];
        }

        $source = app($this->sources[$sourceKey]);

        if (! $source instanceof MenuSourceInterface) {
            throw new InvalidArgumentException("Menu source [{$sourceKey}] must implement MenuSourceInterface.");
        }

        return $source->resolve($item, $locale);
    }

    /**
     * @return array<string, class-string<MenuSourceInterface>>
     */
    public function all(): array
    {
        return $this->sources;
    }
}
