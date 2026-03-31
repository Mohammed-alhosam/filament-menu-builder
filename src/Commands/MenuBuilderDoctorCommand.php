<?php

namespace Alhosam\FilamentMenuBuilder\Commands;

use Alhosam\FilamentMenuBuilder\Services\MenuSourceRegistry;
use Alhosam\FilamentMenuBuilder\Services\MenuTargetResolverRegistry;
use Illuminate\Console\Command;

class MenuBuilderDoctorCommand extends Command
{
    protected $signature = 'menu-builder:doctor';

    protected $description = 'Verify the Filament Menu Builder package bootstrap.';

    public function handle(): int
    {
        $locations = array_keys((array) config('filament-menu-builder.default_locations', []));
        $sources = array_keys(app(MenuSourceRegistry::class)->all());
        $targetResolvers = array_keys(app(MenuTargetResolverRegistry::class)->all());

        $this->components->info('Filament Menu Builder package is loaded.');
        $this->line('Configured locations: '.implode(', ', $locations));
        $this->line('Registered sources: '.($sources !== [] ? implode(', ', $sources) : 'none'));
        $this->line('Registered target resolvers: '.($targetResolvers !== [] ? implode(', ', $targetResolvers) : 'none'));

        return self::SUCCESS;
    }
}
