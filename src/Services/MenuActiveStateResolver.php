<?php

namespace Alhosam\FilamentMenuBuilder\Services;

class MenuActiveStateResolver
{
    public function isActive(string $url): bool
    {
        if (blank($url) || str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return false;
        }

        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');

        return $path === ''
            ? request()->path() === '/'
            : request()->is($path) || request()->is($path.'/*');
    }
}
