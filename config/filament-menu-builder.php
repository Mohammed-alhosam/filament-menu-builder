<?php

use Alhosam\FilamentMenuBuilder\Models\Menu;
use Alhosam\FilamentMenuBuilder\Models\MenuItem;
use Alhosam\FilamentMenuBuilder\Models\MenuLocation;

return [
    'tables' => [
        'locations' => 'menu_builder_locations',
        'menus' => 'menu_builder_menus',
        'items' => 'menu_builder_items',
    ],

    'models' => [
        'location' => MenuLocation::class,
        'menu' => Menu::class,
        'item' => MenuItem::class,
    ],

    'default_locations' => [
        'header' => [
            'name' => ['ar' => 'الترويسة', 'en' => 'Header'],
            'description' => ['ar' => 'القائمة الرئيسية أعلى الموقع', 'en' => 'Primary site navigation'],
        ],
        'footer' => [
            'name' => ['ar' => 'التذييل', 'en' => 'Footer'],
            'description' => ['ar' => 'روابط التذييل', 'en' => 'Footer navigation'],
        ],
        'mobile' => [
            'name' => ['ar' => 'الجوال', 'en' => 'Mobile'],
            'description' => ['ar' => 'تنقل الجوال', 'en' => 'Mobile navigation'],
        ],
    ],

    'defaults' => [
        'max_depth' => 4,
        'cache_enabled' => true,
        'cache_ttl' => 3600,
        'active_location_per_key' => true,
    ],

    'item_types' => [
        'static_url',
        'route',
        'model',
        'dynamic_collection',
        'group',
        'mega_menu',
        'mega_column',
        'separator',
    ],

    'display_modes' => [
        'link',
        'dropdown',
        'mega_menu',
        'column',
        'heading',
        'card_link',
        'featured_link',
    ],

    'visibility' => [
        'devices' => ['all', 'desktop', 'mobile'],
        'languages' => ['all'],
    ],

    'sources' => [],

    'target_resolvers' => [],
];
