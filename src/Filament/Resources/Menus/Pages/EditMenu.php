<?php

namespace Alhosam\FilamentMenuBuilder\Filament\Resources\Menus\Pages;

use Alhosam\FilamentMenuBuilder\Filament\Resources\Menus\MenuResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMenu extends EditRecord
{
    protected static string $resource = MenuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('items')
                ->label('Manage items')
                ->url($this->getResource()::getUrl('items', ['record' => $this->getRecord()])),
            Action::make('preview')
                ->label('Preview')
                ->url($this->getResource()::getUrl('preview', ['record' => $this->getRecord()])),
            DeleteAction::make(),
        ];
    }
}
