<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Registry;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\ConsoleSchools;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** List, add, edit, show/hide and delete for every kind of record in App\Admin\Registry. */
class RecordController extends Controller
{
    private const INSTALLERS = ['apk', 'exe', 'msi', 'dmg', 'pkg', 'zip'];

    private function type(string $key): array
    {
        $type = Registry::find($key);
        abort_if(($type['owner'] ?? false) && ! auth()->user()->isOwner(), 403);

        return $type;
    }

    public function index(Request $request, string $key)
    {
        $type = $this->type($key);
        $q = trim((string) $request->query('q'));
        $query = $type['model']::query()->with($type['with'] ?? []);

        if ($q !== '') {
            $query->where(function ($w) use ($type, $q) {
                foreach ($type['search'] as $col) {
                    $w->orWhere($col, 'like', "%$q%");
                }
            });
        }
        if (in_array($request->query('show'), ['live', 'hidden'], true)) {
            $query->where($type['switch'], $request->query('show') === 'live');
        }
        if (isset($type['order'])) {
            foreach ($type['order'] as $col) {
                $query->orderBy($col);
            }
        } else {
            $query->sorted();
        }

        return view('admin.list', ['type' => $type, 'rows' => $query->paginate(50)->withQueryString()]);
    }

    public function create(string $key)
    {
        $type = $this->type($key);

        return view('admin.form', ['type' => $type, 'record' => new $type['model']]);
    }

    public function edit(string $key, int $id)
    {
        $type = $this->type($key);

        return view('admin.form', ['type' => $type, 'record' => $type['model']::findOrFail($id)]);
    }

    public function store(Request $request, string $key)
    {
        $type = $this->type($key);

        return $this->save($request, $type, new $type['model'], 'added');
    }

    public function update(Request $request, string $key, int $id)
    {
        $type = $this->type($key);

        return $this->save($request, $type, $type['model']::findOrFail($id), 'saved');
    }

    public function toggle(string $key, int $id)
    {
        $type = $this->type($key);
        $record = $type['model']::findOrFail($id);
        $this->guardOwner($record, false);
        $record->update([$type['switch'] => ! $record->{$type['switch']}]);

        return back()->with('ok', ucfirst($type['one']).($record->{$type['switch']} ? ' is now on.' : ' is now off.'));
    }

    public function destroy(string $key, int $id)
    {
        $type = $this->type($key);
        $record = $type['model']::findOrFail($id);
        $this->guardOwner($record, false);

        // Records deleted along with this one leave their files behind unless we remove them too.
        foreach (['testimonials', 'screenshots', 'downloads'] as $children) {
            if (method_exists($record, $children)) {
                $record->$children->each(fn ($child) => $this->deleteFiles($child));
            }
        }
        $this->deleteFiles($record);
        $record->delete();

        return redirect()->route('admin.list', $key)->with('ok', ucfirst($type['one']).' deleted.');
    }

    public function refreshSchools()
    {
        $problem = ConsoleSchools::tryRefresh();

        return back()->with($problem ? 'bad' : 'ok', $problem ? $problem.' The website keeps showing the schools it has.' : 'The schools are up to date with the console.');
    }

    private function save(Request $request, array $type, Model $record, string $done)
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
        $this->guardOwner($record, $record instanceof User && ($values['role'] ?? null) === 'owner' && ($values['is_active'] ?? false));

        $record->fill($values)->save();

        foreach ($oldFiles as [$disk, $path]) {
            if ($path) {
                Storage::disk($disk)->delete($path);
            }
        }

        return redirect()->route('admin.list', $type['key'])->with('ok', ucfirst($type['one'])." $done.");
    }

    /** The last owner who can sign in must stay one, or nobody could manage admins again. */
    private function guardOwner(Model $record, bool $staysOwner): void
    {
        if (! $record instanceof User || ! $record->exists || $staysOwner || ! ($record->isOwner() && $record->is_active)) {
            return;
        }
        if (! User::where('role', 'owner')->where('is_active', true)->whereKeyNot($record->id)->exists()) {
            throw ValidationException::withMessages(['role' => 'This is the only owner. Make someone else an owner first.']);
        }
    }

    private function deleteFiles(Model $record): void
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
