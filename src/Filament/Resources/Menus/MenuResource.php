<?php

namespace Alhosam\FilamentMenuBuilder\Filament\Resources\Menus;

use Alhosam\FilamentMenuBuilder\Filament\Resources\Menus\Pages\CreateMenu;
use Alhosam\FilamentMenuBuilder\Filament\Resources\Menus\Pages\EditMenu;
use Alhosam\FilamentMenuBuilder\Filament\Resources\Menus\Pages\ListMenus;
use Alhosam\FilamentMenuBuilder\Filament\Resources\Menus\Pages\ManageMenuItems;
use Alhosam\FilamentMenuBuilder\Filament\Resources\Menus\Pages\PreviewMenu;
use Alhosam\FilamentMenuBuilder\Filament\Resources\Menus\RelationManagers\MenuItemsRelationManager;
use Alhosam\FilamentMenuBuilder\Models\Menu;
use Alhosam\FilamentMenuBuilder\Models\MenuLocation;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class MenuResource extends Resource
{
    protected static ?string $model = Menu::class;

    protected static ?string $slug = 'menu-builder/menus';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-bars-3-bottom-left';

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return __('filament-menu-builder::menu-builder.navigation.group');
    }

    public static function getNavigationLabel(): string
    {
        return __('filament-menu-builder::menu-builder.navigation.menus');
    }

    public static function getModelLabel(): string
    {
        return __('filament-menu-builder::menu-builder.models.menu');
    }

    public static function getPluralModelLabel(): string
    {
        return __('filament-menu-builder::menu-builder.models.menus');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('filament-menu-builder::menu-builder.sections.basic'))
                ->schema([
                    Select::make('menu_location_id')
                        ->label(__('filament-menu-builder::menu-builder.fields.location'))
                        ->options(fn (): array => MenuLocation::query()
                            ->where('is_active', true)
                            ->orderBy('key')
                            ->get()
                            ->mapWithKeys(fn (MenuLocation $location): array => [$location->id => $location->displayName()])
                            ->all())
                        ->searchable()
                        ->preload(),
                    TextInput::make('name.ar')
                        ->label(__('filament-menu-builder::menu-builder.fields.name_ar'))
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function ($state, $set, $get): void {
                            if (blank($get('slug'))) {
                                $set('slug', Str::slug((string) $state));
                            }
                        }),
                    TextInput::make('name.en')
                        ->label(__('filament-menu-builder::menu-builder.fields.name_en'))
                        ->maxLength(255),
                    TextInput::make('slug')
                        ->label(__('filament-menu-builder::menu-builder.fields.slug'))
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),
                    Textarea::make('description.ar')
                        ->label(__('filament-menu-builder::menu-builder.fields.description_ar'))
                        ->rows(3),
                    Textarea::make('description.en')
                        ->label(__('filament-menu-builder::menu-builder.fields.description_en'))
                        ->rows(3),
                    Toggle::make('is_active')
                        ->label(__('filament-menu-builder::menu-builder.fields.is_active'))
                        ->default(true),
                    Toggle::make('is_system')
                        ->label(__('filament-menu-builder::menu-builder.fields.is_system'))
                        ->default(false),
                    TextInput::make('max_depth')
                        ->label(__('filament-menu-builder::menu-builder.fields.max_depth'))
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(10)
                        ->default(config('filament-menu-builder.defaults.max_depth')),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('filament-menu-builder::menu-builder.fields.name_ar'))
                    ->formatStateUsing(fn ($state, Menu $record): string => $record->displayName())
                    ->searchable(),
                TextColumn::make('location.name')
                    ->label(__('filament-menu-builder::menu-builder.fields.location'))
                    ->formatStateUsing(fn ($state, Menu $record): string => $record->location?->displayName() ?? '—'),
                TextColumn::make('slug')
                    ->label(__('filament-menu-builder::menu-builder.fields.slug'))
                    ->searchable(),
                TextColumn::make('items_count')
                    ->counts('items')
                    ->label(__('filament-menu-builder::menu-builder.models.items'))
                    ->badge(),
                IconColumn::make('is_active')
                    ->label(__('filament-menu-builder::menu-builder.fields.is_active'))
                    ->boolean(),
            ])
            ->recordActions([
                Action::make('items')
                    ->label('Manage items')
                    ->url(fn (Menu $record): string => static::getUrl('items', ['record' => $record])),
                Action::make('preview')
                    ->label('Preview')
                    ->url(fn (Menu $record): string => static::getUrl('preview', ['record' => $record])),
                EditAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            MenuItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMenus::route('/'),
            'create' => CreateMenu::route('/create'),
            'edit' => EditMenu::route('/{record}/edit'),
            'items' => ManageMenuItems::route('/{record}/items'),
            'preview' => PreviewMenu::route('/{record}/preview'),
        ];
    }
}
