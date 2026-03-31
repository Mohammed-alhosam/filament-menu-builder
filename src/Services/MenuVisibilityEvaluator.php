<?php

namespace Alhosam\FilamentMenuBuilder\Services;

use Alhosam\FilamentMenuBuilder\Models\MenuItem;
use Illuminate\Support\Carbon;

class MenuVisibilityEvaluator
{
    public function isVisible(MenuItem $item, ?string $locale = null): bool
    {
        $visibility = $item->visibility ?? [];
        $locale ??= app()->getLocale();

        $languages = $visibility['languages'] ?? ['all'];

        if (! in_array('all', $languages, true) && ! in_array($locale, $languages, true)) {
            return false;
        }

        $dateFrom = $visibility['date_from'] ?? null;
        $dateTo = $visibility['date_to'] ?? null;
        $today = Carbon::now();

        if ($dateFrom && $today->lt(Carbon::parse($dateFrom))) {
            return false;
        }

        if ($dateTo && $today->gt(Carbon::parse($dateTo))) {
            return false;
        }

        return true;
    }
}
