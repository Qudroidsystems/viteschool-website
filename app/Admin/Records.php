<?php

namespace App\Admin;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Checks, saves and deletes the records in App\Admin\Registry. Used by the admin portal and by the console. */
class Records
{
    private const INSTALLERS = ['apk', 'exe', 'msi', 'dmg', 'pkg', 'zip'];

    public static function save(Request $request, array $type, Model $record): Model
    {
        $rules = [];
        foreach ($type['fields'] as $name => $f) {
            $kind = $f['type'] ?? 'text';
            $rules[$name] = match ($kind) {
                'image' => [($f['required'] ?? false) && ! $record->$name ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
                'installer' => ['nullable', 'file', 'max:512000', fn ($attr, $file, $fail) => in_array(strtolower($file->getClientOriginalExtension()), self::INSTALLERS, true) || $fail('Upload an APK, EXE, MSI, DMG, PKG or ZIP file.')],
                'password' => [$record->exists ? 'nullable' : 'required', 'string', 'min:10', 'max:100'],
                'checks' => ['nullable', 'array'],
                'checkbox' => ['nullable', 'boolean'],
                default => explode('|', $f['rules'] ?? match ($kind) {
                    'url' => 'nullable|url:http,https|max:255',
                    'date' => 'nullable|date',
                    'markdown' => 'nullable|string|max:60000',
                    'textarea' => 'nullable|string|max:2000',
                    default => 'nullable|string|max:255',
                }),
            };
            if ($kind === 'checks') {
                $rules["$name.*"] = [Rule::in(array_keys($f['options']()))];
            }
            if ($f['unique'] ?? false) {
                $rules[$name][] = Rule::unique($record->getTable(), $name)->ignore($record->getKey());
            }
        }
        $data = $request->validate($rules, [], array_map(fn ($f) => Str::lower($f['label']), $type['fields']));

        $values = [];
        $oldFiles = [];
        foreach ($type['fields'] as $name => $f) {
            switch ($f['type'] ?? 'text') {
                case 'checkbox':
                    $values[$name] = $request->boolean($name);
                    break;
                case 'number':
                    $values[$name] = (int) ($data[$name] ?? 0);
                    break;
                case 'checks':
                    $values[$name] = array_values($data[$name] ?? []);
                    break;
                case 'password':
                    if (filled($data[$name] ?? null)) {
                        $values[$name] = $data[$name];
                    }
                    break;
                case 'image':
                case 'installer':
                    $disk = $f['type'] === 'image' ? 'uploads' : 'installers';
                    if (($file = $request->file($name)) instanceof UploadedFile) {
                        $oldFiles[] = [$disk, $record->$name];
                        $ext = $disk === 'uploads' ? $file->extension() : strtolower($file->getClientOriginalExtension());
                        $values[$name] = $file->storeAs($type['key'], Str::random(24).'.'.$ext, $disk);
                        if ($disk === 'installers') {
                            $values += ['file_name' => Str::limit($file->getClientOriginalName(), 200, ''), 'file_size' => $file->getSize()];
                        }
                    } elseif ($request->boolean("remove_$name") && ! ($f['required'] ?? false)) {
                        $oldFiles[] = [$disk, $record->$name];
                        $values[$name] = null;
                        if ($disk === 'installers') {
                            $values += ['file_name' => null, 'file_size' => null];
                        }
                    }
                    break;
                default:
                    $values[$name] = $data[$name] ?? null;
            }
        }

        if ($type['key'] === 'downloads' && blank($values['url'] ?? null) && blank(array_key_exists('file', $values) ? $values['file'] : $record->file)) {
            throw ValidationException::withMessages(['url' => 'Add a link or upload a file.']);
        }
        self::guardOwner($record, $record instanceof User && ($values['role'] ?? null) === 'owner' && ($values['is_active'] ?? false));

        $record->fill($values)->save();

        foreach ($oldFiles as [$disk, $path]) {
            if ($path) {
                Storage::disk($disk)->delete($path);
            }
        }

        return $record;
    }

    public static function delete(Model $record): void
    {
        self::guardOwner($record, false);

        // Records deleted along with this one leave their files behind unless we remove them too.
        foreach (['testimonials', 'screenshots', 'downloads'] as $children) {
            if (method_exists($record, $children)) {
                $record->$children->each(fn ($child) => self::deleteFiles($child));
            }
        }
        self::deleteFiles($record);
        $record->delete();
    }

    /** The last owner who can sign in must stay one, or nobody could manage admins again. */
    public static function guardOwner(Model $record, bool $staysOwner): void
    {
        if (! $record instanceof User || ! $record->exists || $staysOwner || ! ($record->isOwner() && $record->is_active)) {
            return;
        }
        if (! User::where('role', 'owner')->where('is_active', true)->whereKeyNot($record->id)->exists()) {
            throw ValidationException::withMessages(['role' => 'This is the only owner. Make someone else an owner first.']);
        }
    }

    private static function deleteFiles(Model $record): void
    {
        foreach (['logo', 'photo', 'image', 'icon', 'file'] as $col) {
            $path = $record->getAttributes()[$col] ?? null;
            // A feature's "icon" is an icon name, not an upload; uploads always sit in a folder.
            if ($path && str_contains($path, '/')) {
                Storage::disk($col === 'file' ? 'installers' : 'uploads')->delete($path);
            }
        }
    }
}
