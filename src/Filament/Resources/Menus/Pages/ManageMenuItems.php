<?php

namespace Alhosam\FilamentMenuBuilder\Filament\Resources\Menus\Pages;

use Alhosam\FilamentMenuBuilder\Filament\Resources\Menus\MenuResource;
use Alhosam\FilamentMenuBuilder\Filament\Resources\Menus\Schemas\MenuItemForm;
use Alhosam\FilamentMenuBuilder\Filament\Resources\Menus\Tables\MenuItemsTable;
use Filament\Actions\Action;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class ManageMenuItems extends ManageRelatedRecords
{
    protected static string $resource = MenuResource::class;

    protected static string $relationship = 'items';

    public function getTitle(): string
    {
        return $this->getRecord()->displayName().' / '.__('filament-menu-builder::menu-builder.models.items');
    }

    public function form(Schema $schema): Schema
    {
        return MenuItemForm::configure($schema, $this->getRecord());
    }

    public function table(Table $table): Table
    {
        return MenuItemsTable::configure($table, $this->getRecord());
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('edit_menu')
                ->label('Edit menu')
                ->url($this->getResource()::getUrl('edit', ['record' => $this->getRecord()])),
            Action::make('preview')
                ->label('Preview')
                ->url($this->getResource()::getUrl('preview', ['record' => $this->getRecord()])),
        ];
    }
}
