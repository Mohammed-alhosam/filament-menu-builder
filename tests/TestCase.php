<?php

namespace Alhosam\FilamentMenuBuilder\Tests;

use Alhosam\FilamentMenuBuilder\FilamentMenuBuilderServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            FilamentMenuBuilderServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set(
            'filament-menu-builder',
            require dirname(__DIR__).'/config/filament-menu-builder.php',
        );
    }
}
