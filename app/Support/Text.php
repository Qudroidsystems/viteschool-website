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

    /** The number the way WhatsApp links need it: a Nigerian 0803... becomes 234803... */
    public static function whatsapp(?string $number): string
    {
        $digits = preg_replace('/^00/', '', preg_replace('/\D/', '', (string) $number));

        return preg_replace('/^(?:2340|0)(?=\d{10}$)/', '234', $digits);
    }

    public static function upload(?string $path): ?string
    {
        return $path ? asset('uploads/'.$path) : null;
    }
}
