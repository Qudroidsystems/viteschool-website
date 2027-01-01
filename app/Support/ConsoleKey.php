<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

/** The key that lets the Viteschool console manage this website. It is kept encrypted and shown once, inside the connection code. */
class ConsoleKey
{
    public static function read(): ?string
    {
        try {
            return ($saved = Setting::read('console_key')) ? Crypt::decryptString($saved) : null;
        } catch (DecryptException) {
            return null; // APP_KEY was changed: make a new code
        }
    }

    /** Makes a new key, which ends the old one, and returns the code to paste in the console. */
    public static function newCode(): string
    {
        $key = Str::random(64);
        Setting::put('console_key', Crypt::encryptString($key));

        return 'VSW1.'.rtrim(strtr(base64_encode(json_encode(['u' => url('/'), 'k' => $key], JSON_UNESCAPED_SLASHES)), '+/', '-_'), '=');
    }

    public static function forget(): void
    {
        Setting::put('console_key', null);
    }

    /** The same signature the portals use: App\Services\Signature in the console. */
    public static function sign(string $key, string $method, string $path, string $time, string $nonce, string $body): string
    {
        return hash_hmac('sha256', implode("\n", [strtoupper($method), trim($path, '/'), $time, $nonce, hash('sha256', $body)]), $key);
    }
}
