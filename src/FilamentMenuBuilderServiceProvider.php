<?php

namespace Alhosam\FilamentMenuBuilder;

use Alhosam\FilamentMenuBuilder\Commands\MenuBuilderDoctorCommand;
use Alhosam\FilamentMenuBuilder\Services\MenuActiveStateResolver;
use Alhosam\FilamentMenuBuilder\Services\MenuBuilderService;
use Alhosam\FilamentMenuBuilder\Services\MenuCacheManager;
use Alhosam\FilamentMenuBuilder\Services\MenuSourceRegistry;
use Alhosam\FilamentMenuBuilder\Services\MenuTargetResolverRegistry;
use Alhosam\FilamentMenuBuilder\Services\MenuUrlResolver;
use Alhosam\FilamentMenuBuilder\Services\MenuVisibilityEvaluator;
use Illuminate\Support\Facades\Blade;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentMenuBuilderServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('filament-menu-builder')
            ->hasConfigFile()
            ->hasViews()
            ->hasMigrations()
            ->hasCommand(MenuBuilderDoctorCommand::class);
    }

    public function packageBooted(): void
    {
        $this->mergeConfigFrom(
            $this->getPackageBaseDir().'/config/filament-menu-builder.php',
            'filament-menu-builder',
        );

        $this->loadMigrationsFrom($this->getPackageBaseDir().'/database/migrations');
        $this->loadTranslationsFrom($this->getPackageBaseDir().'/resources/lang', 'filament-menu-builder');
        $this->loadViewsFrom($this->getPackageBaseDir().'/resources/views', 'filament-menu-builder');
        Blade::componentNamespace('Alhosam\\FilamentMenuBuilder\\View\\Components', 'filament-menu-builder');

        $this->app->singleton(MenuUrlResolver::class);
        $this->app->singleton(MenuVisibilityEvaluator::class);
        $this->app->singleton(MenuActiveStateResolver::class);
        $this->app->singleton(MenuCacheManager::class);
        $this->app->singleton(MenuSourceRegistry::class);
        $this->app->singleton(MenuTargetResolverRegistry::class);
        $this->app->singleton(MenuBuilderService::class);

        foreach ((array) config('filament-menu-builder.sources', []) as $key => $source) {
            $this->app->make(MenuSourceRegistry::class)->register($key, $source);
        }

        foreach ((array) config('filament-menu-builder.target_resolvers', []) as $key => $resolver) {
            $this->app->make(MenuTargetResolverRegistry::class)->register($key, $resolver);
        }

        if ($this->app->runningInConsole()) {
            $this->commands([
                MenuBuilderDoctorCommand::class,
            ]);

            $this->publishes([
                $this->getPackageBaseDir().'/config/filament-menu-builder.php' => config_path('filament-menu-builder.php'),
            ], 'filament-menu-builder-config');

            $this->publishes($this->migrationPublishPaths(), 'filament-menu-builder-migrations');
        }
    }

    protected function getPackageBaseDir(): string
    {
        return dirname(__DIR__);
    }

    protected function migrationPublishPaths(): array
    {
        return collect(glob($this->getPackageBaseDir().'/database/migrations/*.php') ?: [])
            ->mapWithKeys(fn (string $path): array => [
                $path => database_path('migrations/'.basename($path)),
            ])
            ->all();
    }
}
