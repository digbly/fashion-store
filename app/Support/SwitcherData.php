<?php

namespace App\Support;

use Digbly\Core\Models\Language;

/**
 * Links of the header language switcher.
 */
class SwitcherData
{
    /**
     * Catalogue, product and page lookups accept a slug of any language, so the
     * current path stays valid under another language prefix.
     *
     * @return list<array{code: string, name: string, url: string, active: bool}>
     */
    public function languages(): array
    {
        if (setting('multiple_language', 'none') !== 'prefix') {
            return [];
        }

        $segments = request()->segments();

        if ($segments !== [] && Language::existsCode($segments[0])) {
            array_shift($segments);
        }

        $path = implode('/', $segments);

        return Language::query()
            ->orderBy('id')
            ->get()
            ->map(fn (Language $language) => [
                'code' => $language->code,
                'name' => $language->name,
                'url' => home_url($path ?: null, $language->code),
                'active' => $language->code === app()->getLocale(),
            ])
            ->all();
    }
}
