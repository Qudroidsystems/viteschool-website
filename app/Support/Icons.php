<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/** Line icons from Lucide (ISC licence), kept in resources/icons. */
class Icons
{
    private static array $loaded = [];

    public static function names(): array
    {
        return array_map(fn ($f) => basename($f, '.svg'), glob(resource_path('icons/*.svg')));
    }

    public static function svg(?string $name, int $size = 22): HtmlString
    {
        $name = preg_replace('/[^a-z0-9-]/', '', (string) $name);
        self::$loaded[$name] ??= is_file($f = resource_path("icons/$name.svg")) ? file_get_contents($f) : file_get_contents(resource_path('icons/check.svg'));

        return new HtmlString(str_replace('<svg', '<svg width="'.$size.'" height="'.$size.'" aria-hidden="true"', self::$loaded[$name]));
    }
}
