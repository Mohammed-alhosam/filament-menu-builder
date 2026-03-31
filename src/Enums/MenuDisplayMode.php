<?php

namespace Alhosam\FilamentMenuBuilder\Enums;

enum MenuDisplayMode: string
{
    case Link = 'link';
    case Dropdown = 'dropdown';
    case MegaMenu = 'mega_menu';
    case Column = 'column';
    case Heading = 'heading';
    case CardLink = 'card_link';
    case FeaturedLink = 'featured_link';
}
