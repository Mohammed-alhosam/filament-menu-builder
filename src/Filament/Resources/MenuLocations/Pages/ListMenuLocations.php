<?php

namespace Alhosam\FilamentMenuBuilder\Filament\Resources\MenuLocations\Pages;

use Alhosam\FilamentMenuBuilder\Filament\Resources\MenuLocations\MenuLocationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMenuLocations extends ListRecords
{
    protected static string $resource = MenuLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
