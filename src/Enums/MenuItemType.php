<?php

namespace Alhosam\FilamentMenuBuilder\Enums;

enum MenuItemType: string
{
    case StaticUrl = 'static_url';
    case Route = 'route';
    case Model = 'model';
    case DynamicCollection = 'dynamic_collection';
    case Group = 'group';
    case MegaMenu = 'mega_menu';
    case MegaColumn = 'mega_column';
    case Separator = 'separator';
}
