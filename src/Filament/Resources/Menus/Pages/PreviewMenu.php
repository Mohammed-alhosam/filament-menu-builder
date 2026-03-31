<?php

namespace Alhosam\FilamentMenuBuilder\Filament\Resources\Menus\Pages;

use Alhosam\FilamentMenuBuilder\Filament\Resources\Menus\MenuResource;
use Alhosam\FilamentMenuBuilder\Services\MenuBuilderService;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;

class PreviewMenu extends ViewRecord
{
    protected static string $resource = MenuResource::class;

    protected string $view = 'filament-menu-builder::filament.resources.menus.pages.preview-menu';

    public function getTitle(): string
    {
        return $this->getRecord()->displayName();
    }

    public function getPreviewItems(): array
    {
        return app(MenuBuilderService::class)->buildForMenu($this->getRecord());
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('edit')
                ->label('Edit menu')
                ->url($this->getResource()::getUrl('edit', ['record' => $this->getRecord()])),
        ];
    }
}
