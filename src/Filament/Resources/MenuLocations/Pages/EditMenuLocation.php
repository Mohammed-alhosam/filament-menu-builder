<?php

namespace Alhosam\FilamentMenuBuilder\Filament\Resources\MenuLocations\Pages;

use Alhosam\FilamentMenuBuilder\Filament\Resources\MenuLocations\MenuLocationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMenuLocation extends EditRecord
{
    protected static string $resource = MenuLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
