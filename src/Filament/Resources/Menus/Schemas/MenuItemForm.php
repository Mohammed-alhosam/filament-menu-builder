<?php

namespace Alhosam\FilamentMenuBuilder\Filament\Resources\Menus\Schemas;

use Alhosam\FilamentMenuBuilder\Enums\MenuDisplayMode;
use Alhosam\FilamentMenuBuilder\Enums\MenuItemType;
use Alhosam\FilamentMenuBuilder\Models\Menu;
use Alhosam\FilamentMenuBuilder\Models\MenuItem;
use Alhosam\FilamentMenuBuilder\Services\MenuSourceRegistry;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class MenuItemForm
{
    public static function configure(Schema $schema, Menu $menu): Schema
    {
        return $schema->components([
            Section::make(__('filament-menu-builder::menu-builder.sections.basic'))
                ->schema([
                    TextInput::make('title.ar')
                        ->label(__('filament-menu-builder::menu-builder.fields.title_ar'))
                        ->required()
                        ->maxLength(255),
                    TextInput::make('title.en')
                        ->label(__('filament-menu-builder::menu-builder.fields.title_en'))
                        ->maxLength(255),
                    TextInput::make('subtitle.ar')
                        ->label(__('filament-menu-builder::menu-builder.fields.subtitle_ar'))
                        ->maxLength(255),
                    TextInput::make('subtitle.en')
                        ->label(__('filament-menu-builder::menu-builder.fields.subtitle_en'))
                        ->maxLength(255),
                    Select::make('type')
                        ->label(__('filament-menu-builder::menu-builder.fields.type'))
                        ->options(collect(MenuItemType::cases())->mapWithKeys(fn (MenuItemType $case): array => [
                            $case->value => Str::headline($case->value),
                        ])->all())
                        ->required()
                        ->default(MenuItemType::StaticUrl->value)
                        ->live(),
                    Select::make('display_mode')
                        ->label(__('filament-menu-builder::menu-builder.fields.display_mode'))
                        ->options(collect(MenuDisplayMode::cases())->mapWithKeys(fn (MenuDisplayMode $case): array => [
                            $case->value => Str::headline($case->value),
                        ])->all())
                        ->default(MenuDisplayMode::Link->value)
                        ->required(),
                    Select::make('parent_id')
                        ->label(__('filament-menu-builder::menu-builder.fields.parent'))
                        ->options(fn (?MenuItem $record): array => static::getParentOptions($menu, $record))
                        ->searchable()
                        ->preload(),
                    TextInput::make('sort_order')
                        ->label(__('filament-menu-builder::menu-builder.fields.sort_order'))
                        ->numeric()
                        ->default(0)
                        ->required(),
                ])
                ->columns(2),
            Section::make(__('filament-menu-builder::menu-builder.sections.targeting'))
                ->schema([
                    TextInput::make('target_url')
                        ->label(__('filament-menu-builder::menu-builder.fields.target_url'))
                        ->maxLength(2048)
                        ->visible(fn ($get): bool => ! in_array($get('type'), [
                            MenuItemType::Group->value,
                            MenuItemType::MegaMenu->value,
                            MenuItemType::MegaColumn->value,
                            MenuItemType::DynamicCollection->value,
                        ], true)),
                    TextInput::make('target_route')
                        ->label(__('filament-menu-builder::menu-builder.fields.target_route'))
                        ->maxLength(255),
                    TextInput::make('target_type')
                        ->label(__('filament-menu-builder::menu-builder.fields.target_type'))
                        ->maxLength(100),
                    TextInput::make('target_id')
                        ->label(__('filament-menu-builder::menu-builder.fields.target_id'))
                        ->numeric(),
                    TextInput::make('query_key')
                        ->label(__('filament-menu-builder::menu-builder.fields.query_key'))
                        ->maxLength(100),
                    Select::make('settings.source')
                        ->label(__('filament-menu-builder::menu-builder.fields.source'))
                        ->options(fn (): array => static::getSourceOptions())
                        ->searchable()
                        ->preload()
                        ->visible(fn ($get): bool => $get('type') === MenuItemType::DynamicCollection->value),
                    Select::make('settings.sort')
                        ->label(__('filament-menu-builder::menu-builder.fields.sort'))
                        ->options([
                            'latest' => 'latest',
                            'oldest' => 'oldest',
                            'featured_first' => 'featured_first',
                            'alphabetical' => 'alphabetical',
                        ])
                        ->visible(fn ($get): bool => $get('type') === MenuItemType::DynamicCollection->value),
                    TextInput::make('settings.limit')
                        ->label(__('filament-menu-builder::menu-builder.fields.limit'))
                        ->numeric()
                        ->default(6)
                        ->visible(fn ($get): bool => $get('type') === MenuItemType::DynamicCollection->value),
                ])
                ->columns(2),
            Section::make(__('filament-menu-builder::menu-builder.sections.behavior'))
                ->schema([
                    Toggle::make('is_active')
                        ->label(__('filament-menu-builder::menu-builder.fields.is_active'))
                        ->default(true),
                    Toggle::make('is_clickable')
                        ->label(__('filament-menu-builder::menu-builder.fields.is_clickable'))
                        ->default(true),
                    Toggle::make('open_in_new_tab')
                        ->label(__('filament-menu-builder::menu-builder.fields.open_in_new_tab'))
                        ->default(false),
                    TextInput::make('icon')
                        ->label(__('filament-menu-builder::menu-builder.fields.icon'))
                        ->maxLength(255),
                    TextInput::make('css_class')
                        ->label(__('filament-menu-builder::menu-builder.fields.css_class'))
                        ->maxLength(255),
                    TextInput::make('badge.ar')
                        ->label(__('filament-menu-builder::menu-builder.fields.badge_ar'))
                        ->maxLength(255),
                    TextInput::make('badge.en')
                        ->label(__('filament-menu-builder::menu-builder.fields.badge_en'))
                        ->maxLength(255),
                    TextInput::make('settings.columns')
                        ->label(__('filament-menu-builder::menu-builder.fields.columns'))
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(6)
                        ->default(4)
                        ->visible(fn ($get): bool => $get('type') === MenuItemType::MegaMenu->value),
                    Toggle::make('settings.show_images')
                        ->label(__('filament-menu-builder::menu-builder.fields.show_images'))
                        ->default(false)
                        ->visible(fn ($get): bool => $get('type') === MenuItemType::MegaMenu->value),
                    Toggle::make('settings.show_descriptions')
                        ->label(__('filament-menu-builder::menu-builder.fields.show_descriptions'))
                        ->default(false)
                        ->visible(fn ($get): bool => $get('type') === MenuItemType::MegaMenu->value),
                ])
                ->columns(2),
        ]);
    }

    protected static function getParentOptions(Menu $menu, ?MenuItem $record = null): array
    {
        return $menu->items()
            ->when($record, fn ($query) => $query->whereKeyNot($record->getKey()))
            ->orderBy('depth')
            ->orderBy('sort_order')
            ->get()
            ->reject(fn (MenuItem $item): bool => $record ? in_array($item->getKey(), $record->descendantIds(), true) : false)
            ->mapWithKeys(fn (MenuItem $item): array => [
                $item->id => str_repeat('-- ', max(0, $item->depth)).$item->displayTitle(),
            ])
            ->all();
    }

    protected static function getSourceOptions(): array
    {
        return collect(app(MenuSourceRegistry::class)->all())
            ->mapWithKeys(function (string $sourceClass, string $key): array {
                $source = app($sourceClass);

                return [$key => method_exists($source, 'label') ? $source->label() : $key];
            })
            ->all();
    }
}
