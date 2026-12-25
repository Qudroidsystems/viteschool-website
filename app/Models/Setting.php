<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public $timestamps = false;

    public $incrementing = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    protected $guarded = [];

    private static ?array $all = null;

    public static function read(string $key, ?string $default = null): ?string
    {
        self::$all ??= self::pluck('value', 'key')->all();
        $value = self::$all[$key] ?? null;

        return $value === null || $value === '' ? $default : $value;
    }

    public static function put(string $key, ?string $value): void
    {
        self::updateOrCreate(['key' => $key], ['value' => $value]);
        self::$all = null;
    }

    public static function forgetLoaded(): void
    {
        self::$all = null;
    }
}
