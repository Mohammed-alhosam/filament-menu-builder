<?php

namespace Alhosam\FilamentMenuBuilder\View\Components;

use Alhosam\FilamentMenuBuilder\Services\MenuBuilderService;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Menu extends Component
{
    public array $items;

    public function __construct(
        public string $location,
        public string $variant = 'default',
        ?array $items = null,
    ) {
        $this->items = $items ?? app(MenuBuilderService::class)->buildForLocation($location, variant: $variant);
    }

    public function render(): View
    {
        return view('filament-menu-builder::components.menu');
    }
}
