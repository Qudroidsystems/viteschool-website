<?php

namespace App\Support;

use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class Text
{
    /** Admin-written Markdown as safe HTML: raw HTML and javascript: links are removed. */
    public static function markdown(?string $text): HtmlString
    {
        return new HtmlString(Str::markdown((string) $text, ['html_input' => 'strip', 'allow_unsafe_links' => false]));
    }

    public static function upload(?string $path): ?string
    {
        return $path ? asset('uploads/'.$path) : null;
    }
}
