<?php

namespace App\Support;

use Carbon\CarbonInterface;

class StoreTheme
{
    public const AUTOMATIC = 'auto';

    public const FALLBACK = 'classic';

    /** @return list<string> */
    public static function choices(): array
    {
        return [self::AUTOMATIC, ...array_keys(config('store.themes'))];
    }

    /** Turns a visitor's saved choice into a theme to show. Unknown choices count as automatic. */
    public static function resolve(?string $choice): string
    {
        return array_key_exists((string) $choice, config('store.themes'))
            ? $choice
            : self::forDate(now(config('store.timezone')));
    }

    public static function forDate(CarbonInterface $date): string
    {
        foreach (config('store.themes') as $theme => $settings) {
            if (self::includes($settings['dated'] ?? [], $date->format('Y-m-d'))
                || self::includes($settings['yearly'] ?? [], $date->format('m-d'))) {
                return $theme;
            }
        }

        return self::FALLBACK;
    }

    /** @param list<array{string, string}> $ranges */
    private static function includes(array $ranges, string $day): bool
    {
        foreach ($ranges as [$from, $to]) {
            if ($day >= $from && $day <= $to) {
                return true;
            }
        }

        return false;
    }
}
