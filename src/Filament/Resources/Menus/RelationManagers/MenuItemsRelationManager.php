<?php

namespace Alhosam\FilamentMenuBuilder\Filament\Resources\Menus\RelationManagers;

use Alhosam\FilamentMenuBuilder\Filament\Resources\Menus\Schemas\MenuItemForm;
use Alhosam\FilamentMenuBuilder\Filament\Resources\Menus\Tables\MenuItemsTable;
use Alhosam\FilamentMenuBuilder\Models\Menu;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class MenuItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'filament-menu-builder::menu-builder.models.items';

    public function form(Schema $schema): Schema
    {
        /** @var Menu $menu */
        $menu = $this->getOwnerRecord();

        return MenuItemForm::configure($schema, $menu);
    }

    public function table(Table $table): Table
    {
        /** @var Menu $menu */
        $menu = $this->getOwnerRecord();

        return MenuItemsTable::configure($table, $menu);
    }
}
