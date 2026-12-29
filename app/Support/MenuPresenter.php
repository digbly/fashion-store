<?php

namespace App\Support;

use Digbly\Core\Models\Menus\MenuItem;
use Illuminate\Support\Collection;

/**
 * Flattens the nested, translated menu tree into the plain arrays the public
 * Blade views consume.
 */
class MenuPresenter
{
    /**
     * @param  Collection<int, MenuItem>  $items
     * @return array<int, array<string, mixed>>
     */
    public static function items(Collection $items): array
    {
        return $items
            ->sortBy('display_order')
            ->map(fn (MenuItem $item) => self::item($item))
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    public static function item(MenuItem $item): array
    {
        $children = $item->relationLoaded('children') ? $item->children : collect();

        return [
            'id' => $item->getKey(),
            'label' => $item->label,
            'url' => self::localize($item->getUrl()),
            'icon' => $item->icon,
            'target' => $item->target,
            'children' => self::items($children),
        ];
    }

    /**
     * Keep root-relative custom links inside the visitor's language when a
     * prefixed (non-default) language is active.
     */
    protected static function localize(?string $url): ?string
    {
        if (! is_string($url) || ! str_starts_with($url, '/') || str_starts_with($url, '//')) {
            return $url;
        }

        $locale = app()->getLocale();

        if (setting('multiple_language', 'none') !== 'prefix'
            || $locale === setting('language', config('translatable.fallback_locale', 'en'))
            || preg_match('#^/'.preg_quote($locale, '#').'(/|$|\\?)#', $url)) {
            return $url;
        }

        return rtrim('/'.$locale.$url, '/');
    }
}
