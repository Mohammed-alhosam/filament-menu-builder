<?php

namespace Alhosam\FilamentMenuBuilder\Filament\Resources\Menus\Tables;

use Alhosam\FilamentMenuBuilder\Models\Menu;
use Alhosam\FilamentMenuBuilder\Models\MenuItem;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class MenuItemsTable
{
    public static function configure(Table $table, Menu $menu): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('title')
                    ->label(__('filament-menu-builder::menu-builder.fields.title_ar'))
                    ->formatStateUsing(fn ($state, MenuItem $record): string => str_repeat('-- ', max(0, $record->depth)).$record->displayTitle()),
                TextColumn::make('type')
                    ->label(__('filament-menu-builder::menu-builder.fields.type'))
                    ->badge()
                    ->formatStateUsing(fn ($state): string => Str::headline((string) $state)),
                TextColumn::make('parent.title')
                    ->label(__('filament-menu-builder::menu-builder.fields.parent'))
                    ->formatStateUsing(fn ($state, MenuItem $record): string => $record->parent?->displayTitle() ?? '-'),
                TextColumn::make('sort_order')
                    ->label(__('filament-menu-builder::menu-builder.fields.sort_order'))
                    ->badge(),
                IconColumn::make('is_active')
                    ->label(__('filament-menu-builder::menu-builder.fields.is_active'))
                    ->boolean(),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
