<?php

namespace Alhosam\FilamentMenuBuilder\Filament\Resources\MenuLocations;

use Alhosam\FilamentMenuBuilder\Filament\Resources\MenuLocations\Pages\CreateMenuLocation;
use Alhosam\FilamentMenuBuilder\Filament\Resources\MenuLocations\Pages\EditMenuLocation;
use Alhosam\FilamentMenuBuilder\Filament\Resources\MenuLocations\Pages\ListMenuLocations;
use Alhosam\FilamentMenuBuilder\Models\MenuLocation;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MenuLocationResource extends Resource
{
    protected static ?string $model = MenuLocation::class;

    protected static ?string $slug = 'menu-builder/menu-locations';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-map';

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('filament-menu-builder::menu-builder.navigation.group');
    }

    public static function getNavigationLabel(): string
    {
        return __('filament-menu-builder::menu-builder.navigation.locations');
    }

    public static function getModelLabel(): string
    {
        return __('filament-menu-builder::menu-builder.models.location');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament-menu-builder::menu-builder.models.locations');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('filament-menu-builder::menu-builder.sections.basic'))
                ->schema([
                    TextInput::make('key')
                        ->label(__('filament-menu-builder::menu-builder.fields.key'))
                        ->required()
                        ->alphaDash()
                        ->maxLength(100)
                        ->unique(ignoreRecord: true),
                    TextInput::make('name.ar')
                        ->label(__('filament-menu-builder::menu-builder.fields.name_ar'))
                        ->required()
                        ->maxLength(255),
                    TextInput::make('name.en')
                        ->label(__('filament-menu-builder::menu-builder.fields.name_en'))
                        ->maxLength(255),
                    Textarea::make('description.ar')
                        ->label(__('filament-menu-builder::menu-builder.fields.description_ar'))
                        ->rows(3),
                    Textarea::make('description.en')
                        ->label(__('filament-menu-builder::menu-builder.fields.description_en'))
                        ->rows(3),
                    Toggle::make('is_active')
                        ->label(__('filament-menu-builder::menu-builder.fields.is_active'))
                        ->default(true),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')
                    ->label(__('filament-menu-builder::menu-builder.fields.key'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')
                    ->label(__('filament-menu-builder::menu-builder.fields.name_ar'))
                    ->formatStateUsing(fn ($state, MenuLocation $record): string => $record->displayName())
                    ->searchable(),
                TextColumn::make('menus_count')
                    ->counts('menus')
                    ->label(__('filament-menu-builder::menu-builder.models.menus'))
                    ->badge(),
                IconColumn::make('is_active')
                    ->label(__('filament-menu-builder::menu-builder.fields.is_active'))
                    ->boolean(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMenuLocations::route('/'),
            'create' => CreateMenuLocation::route('/create'),
            'edit' => EditMenuLocation::route('/{record}/edit'),
        ];
    }
}
