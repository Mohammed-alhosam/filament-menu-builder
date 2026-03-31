<?php

namespace Alhosam\FilamentMenuBuilder\Services;

use Alhosam\FilamentMenuBuilder\Contracts\MenuTargetResolverInterface;
use Alhosam\FilamentMenuBuilder\Models\MenuItem;
use InvalidArgumentException;

class MenuTargetResolverRegistry
{
    /** @var array<string, class-string<MenuTargetResolverInterface>> */
    protected array $resolvers = [];

    /**
     * @param  class-string<MenuTargetResolverInterface>  $resolver
     */
    public function register(string $key, string $resolver): void
    {
        $this->resolvers[$key] = $resolver;
    }

    public function resolve(MenuItem $item): ?string
    {
        $targetType = $item->target_type;

        if (! $targetType || ! isset($this->resolvers[$targetType])) {
            return null;
        }

        $resolver = app($this->resolvers[$targetType]);

        if (! $resolver instanceof MenuTargetResolverInterface) {
            throw new InvalidArgumentException("Menu target resolver [{$targetType}] must implement MenuTargetResolverInterface.");
        }

        return $resolver->resolve($item);
    }

    /**
     * @return array<string, class-string<MenuTargetResolverInterface>>
     */
    public function all(): array
    {
        return $this->resolvers;
    }
}
