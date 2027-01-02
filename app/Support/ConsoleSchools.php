<?php

namespace App\Support;

use App\Models\Product;
use App\Models\School;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Brings in the schools registered in the Viteschool console.
 *
 * The website always shows its own copy, so it keeps working when the console is down.
 * What the console fills in wins. What it leaves empty stays as it is here.
 * Once it has sent its first schools, its list is the whole list: any other school here is hidden,
 * never deleted. Without a console address the website goes back to showing its own schools.
 */
class ConsoleSchools
{
    public const PATH = '/api/public/schools';

    private const EVERY = 600; // seconds between looks

    private const LOGO_LIMIT = 2 * 1024 * 1024;

    /** Console field => column here, and its longest value. */
    private const FIELDS = [
        'name' => ['name', 255], 'motto' => ['motto', 255], 'town' => ['location', 255], 'address' => ['address', 255],
        'phone' => ['phone', 80], 'email' => ['email', 255], 'website' => ['website_url', 255], 'portal' => ['portal_url', 255],
    ];

    public static function on(): bool
    {
        return filled(Setting::read('console_url'));
    }

    /** After a page has been sent, looks for changes if the last look was a while ago. */
    public static function refreshLater(): void
    {
        if (! self::on() || app()->runningUnitTests() || ! Cache::add('console-schools', true, self::EVERY)) {
            return;
        }
        app()->terminating(fn () => self::tryRefresh(4)); // some servers keep the visitor's connection open meanwhile
    }

    /** Returns what went wrong, or null. */
    public static function tryRefresh(int $patience = 15): ?string
    {
        try {
            self::refresh($patience);

            return null;
        } catch (\Throwable $e) {
            Log::warning('Schools not brought in from the console: '.$e->getMessage());
            Setting::put('console_problem', now()->toIso8601String());

            return $e instanceof RuntimeException ? $e->getMessage() : 'The console did not answer.';
        }
    }

    /** @return int how many schools the console lists */
    public static function refresh(int $patience = 15): int
    {
        $base = rtrim((string) Setting::read('console_url'), '/');
        if ($base === '') {
            throw new RuntimeException('Put the console address in Settings first.');
        }
        $answer = Http::acceptJson()->connectTimeout(4)->timeout($patience)->withoutRedirecting()->get($base.self::PATH);
        if (! $answer->successful()) {
            throw new RuntimeException('The console answered with error '.$answer->status().'.');
        }
        $list = $answer->json('schools');
        if ($answer->json('ok') !== true || ! is_array($list) || ! array_is_list($list)) {
            throw new RuntimeException('The console sent something unexpected.');
        }
        $list = array_map(self::clean(...), $list);
        $ids = array_column($list, 'id');
        if (count($ids) !== count(array_unique($ids))) {
            throw new RuntimeException('The console sent the same school twice.');
        }

        $logos = DB::transaction(function () use ($list, $ids) {
            $logos = [];
            foreach ($list as $row) {
                $school = self::match($row, $ids);
                $school->fill(array_filter($row['fields'], filled(...)) + ['console_id' => $row['id'], 'console_listed' => true]);
                self::apps($school, $row['type']);
                if (! $school->exists) {
                    $school->sort = (int) School::max('sort') + 10;
                }
                $school->save();
                $logos[] = [$school, $row['logo']];
            }
            // An empty list before the first schools have come means nothing is set up there yet.
            if ($ids || School::whereNotNull('console_id')->exists()) {
                School::where(fn ($q) => $q->whereNull('console_id')->orWhereNotIn('console_id', $ids))->update(['console_listed' => false]);
            }

            return $logos;
        });
        foreach ($logos as [$school, $logo]) {
            self::logo($school, $logo, $base);
        }
        Setting::put('console_seen', now()->toIso8601String());
        Setting::put('console_problem', null);

        return count($list);
    }

    private static function clean(mixed $row): array
    {
        $id = is_array($row) ? ($row['id'] ?? null) : null;
        if (! (is_string($id) || is_int($id)) || ! preg_match('/^[\w.-]{1,64}$/', (string) $id) || ! is_string($row['name'] ?? null) || blank($row['name'])) {
            throw new RuntimeException('The console sent a school without an id or a name.');
        }
        $fields = [];
        foreach (self::FIELDS as $key => [$column, $max]) {
            $value = is_string($row[$key] ?? null) ? trim($row[$key]) : '';
            $good = match ($key) {
                'website', 'portal' => self::link($value) && mb_strlen($value) <= $max,
                'email' => filter_var($value, FILTER_VALIDATE_EMAIL) && mb_strlen($value) <= $max,
                default => true,
            };
            $fields[$column] = $good ? mb_substr($value, 0, $max) : '';
        }

        // A portal opened over plain http names its logo that way too. It is still fetched over https only.
        $logo = is_string($row['logo'] ?? null) ? preg_replace('#^http://#i', 'https://', trim($row['logo'])) : '';

        return [
            'id' => (string) $id, 'fields' => $fields,
            'type' => is_string($row['type'] ?? null) ? $row['type'] : null,
            'logo' => self::link($logo, ['https']) && strlen($logo) <= 500 ? $logo : null,
        ];
    }

    private static function link(string $url, array $schemes = ['https', 'http']): bool
    {
        return filter_var($url, FILTER_VALIDATE_URL) && in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), $schemes, true);
    }

    /** The same school here: by its console id, then by portal, then by name. A new one if there is none. */
    private static function match(array $row, array $ids): School
    {
        if ($school = School::where('console_id', $row['id'])->first()) {
            return $school;
        }
        // One that is linked to another school on the list is taken.
        $free = School::query()->where(fn ($q) => $q->whereNull('console_id')->orWhereNotIn('console_id', $ids))->sorted()->get();
        $portal = self::place($row['fields']['portal_url']);
        $name = Str::lower($row['fields']['name']);

        return $free->first(fn ($s) => $portal && self::place($s->portal_url) === $portal)
            ?? $free->first(fn ($s) => Str::lower(trim($s->name)) === $name)
            ?? new School(['is_published' => true]);
    }

    private static function place(?string $url): ?string
    {
        $host = Str::lower((string) parse_url((string) $url, PHP_URL_HOST));

        return $host === '' ? null : $host.rtrim((string) parse_url((string) $url, PHP_URL_PATH), '/');
    }

    /** Fills in the apps that go with the kind of portal, where nobody has chosen any. */
    private static function apps(School $school, ?string $type): void
    {
        $slugs = ['topclass' => ['vite-schools-v1', 'viteschool-classic'], 'csskabba' => ['vite-schools-v2', 'viteschool-x']][$type] ?? null;
        if ($slugs) {
            $school->product_id ??= Product::where('slug', $slugs[0])->value('id');
            $school->desktop_product_id ??= Product::where('slug', $slugs[1])->value('id');
        }
    }

    /** Copies the logo here, so the page does not wait for the school's own server. */
    private static function logo(School $school, ?string $url, string $base): void
    {
        if (! $url || $url === $school->console_logo) {
            return;
        }
        // A logo that is already here stays until the console's one changes.
        if ($school->logo && ! $school->console_logo) {
            $school->update(['console_logo' => $url]);

            return;
        }
        $host = parse_url($url, PHP_URL_HOST);
        if (! in_array($host, [parse_url((string) $school->portal_url, PHP_URL_HOST), parse_url($base, PHP_URL_HOST)], true)) {
            Log::warning('Logo not copied: it is on another address.', ['school' => $school->id]);

            return;
        }
        try {
            $answer = Http::connectTimeout(4)->timeout(15)->withoutRedirecting()->withOptions([
                'progress' => function ($total, $now) {
                    if (max($total, $now) > self::LOGO_LIMIT) {
                        throw new RuntimeException('The logo is too big.');
                    }
                },
            ])->get($url);
            $picture = $answer->successful() ? $answer->body() : '';
            $info = $picture !== '' && strlen($picture) <= self::LOGO_LIMIT ? @getimagesizefromstring($picture) : false;
            $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$info[2] ?? 0] ?? null;
            if (! $ext) {
                throw new RuntimeException('It is not a JPG, PNG or WebP picture.');
            }
            $path = 'schools/'.Str::random(24).'.'.$ext;
            if (! Storage::disk('uploads')->put($path, $picture)) {
                throw new RuntimeException('It could not be saved.');
            }
            $old = $school->logo;
            $school->update(['logo' => $path, 'console_logo' => $url]);
            if ($old && ! str_starts_with($old, 'seed/')) {
                Storage::disk('uploads')->delete($old);
            }
        } catch (\Throwable $e) {
            Log::warning('Logo not copied: '.$e->getMessage(), ['school' => $school->id]); // tried again next time
        }
    }
}
