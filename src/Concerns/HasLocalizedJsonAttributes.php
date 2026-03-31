<?php

namespace Alhosam\FilamentMenuBuilder\Concerns;

trait HasLocalizedJsonAttributes
{
    protected function resolveLocalizedValue(array|string|null $value, ?string $locale = null, ?string $fallback = 'ar'): string
    {
        if (is_string($value)) {
            return $value;
        }

        if (! is_array($value)) {
            return '';
        }

        $locale ??= app()->getLocale();

        return (string) ($value[$locale]
            ?? ($fallback ? ($value[$fallback] ?? null) : null)
            ?? reset($value)
            ?? '');
    }
}
