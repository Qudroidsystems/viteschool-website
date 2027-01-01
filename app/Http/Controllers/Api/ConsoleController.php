<?php

namespace App\Http\Controllers\Api;

use App\Admin\Records;
use App\Admin\Registry;
use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Support\Text;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Lets the Viteschool console manage this website: POST /api/console/site with {"do": "...", ...}.
 * Everything is in the body because the signature covers the body. The content stays in this database,
 * so the website does not need the console to be up. Same checks as the admin portal (App\Admin\Records).
 */
class ConsoleController extends Controller
{
    /** A school's name and contact details belong to the console's own list of schools. */
    private const SCHOOL = ['since', 'photo', 'product_id', 'desktop_product_id', 'uses', 'story', 'sort', 'is_published'];

    /** The connection itself, which could not be repaired from the console once broken. */
    private const PRIVATE_SETTINGS = ['console_url'];

    private const PICTURE_LIMIT = 5 * 1024 * 1024;

    public function __invoke(Request $request): JsonResponse
    {
        $do = [
            'describe' => 'describe', 'list' => 'rows', 'get' => 'record', 'save' => 'save', 'switch' => 'turn', 'delete' => 'remove',
            'settings' => 'settings', 'save_settings' => 'saveSettings',
            'enquiries' => 'enquiries', 'enquiry' => 'enquiry', 'save_enquiry' => 'saveEnquiry', 'delete_enquiry' => 'deleteEnquiry',
        ][$request->string('do')->value()] ?? null;
        if (! $do) {
            return $this->no(422, 'unknown', 'The website does not know how to do that. It may need its latest update.');
        }
        try {
            return response()->json(['ok' => true] + $this->$do($request));
        } catch (ValidationException $e) {
            return $this->no(422, 'invalid', $e->getMessage(), ['errors' => $e->errors()]);
        } catch (ModelNotFoundException) {
            return $this->no(404, 'missing', 'That is no longer on the website.');
        }
    }

    private function no(int $status, string $code, string $message, array $more = []): JsonResponse
    {
        return response()->json(['ok' => false, 'code' => $code, 'message' => $message] + $more, $status);
    }

    private function types(): array
    {
        $types = Arr::except(Registry::all(), ['users']);
        $types['schools']['fields'] = Arr::only($types['schools']['fields'], self::SCHOOL);
        // Installers can be 500 MB, so they are uploaded on the website itself.
        unset($types['downloads']['fields']['file']);

        return $types;
    }

    private function type(Request $request): array
    {
        $key = $request->string('type')->value();
        $type = $this->types()[$key] ?? throw ValidationException::withMessages(['type' => 'The website has no such content.']);

        return $type + ['key' => $key, 'switch' => 'is_published'];
    }

    private function find(Request $request, array $type): Model
    {
        return $type['model']::findOrFail($request->integer('id'));
    }

    private function field(string $name, array $f): array
    {
        $kind = $f['type'] ?? 'text';
        $default = $f['default'] ?? null;

        return [
            'name' => $name, 'label' => $f['label'], 'kind' => $kind, 'help' => $f['help'] ?? null, 'half' => $f['half'] ?? false,
            'required' => str_contains($f['rules'] ?? '', 'required') || ($f['required'] ?? false),
            'default' => $default instanceof \Closure ? $default() : $default,
            'options' => isset($f['options']) ? collect($f['options']())->map(fn ($l, $v) => ['value' => (string) $v, 'label' => $l])->values() : null,
            'max_bytes' => $kind === 'image' ? self::PICTURE_LIMIT : null,
        ];
    }

    private function settingGroups(): array
    {
        return array_filter(array_map(fn ($fields) => Arr::except($fields, self::PRIVATE_SETTINGS), Registry::settings()));
    }

    private function describe(): array
    {
        $fields = fn ($list) => array_values(array_map($this->field(...), array_keys($list), $list));

        return [
            'site' => ['name' => 'Vite Schools', 'url' => route('home')],
            'types' => collect($this->types())->map(fn ($t, $k) => [
                'key' => $k, 'one' => $t['one'], 'many' => $t['many'], 'intro' => $t['intro'], 'icon' => $t['icon'],
                'can_add' => $k !== 'schools', 'can_delete' => $k !== 'schools',
                'columns' => (object) $t['columns'], 'fields' => $fields($t['fields']),
            ])->values(),
            'settings' => collect($this->settingGroups())->map(fn ($list, $title) => ['title' => $title, 'fields' => $fields($list)])->values(),
            'enquiry_statuses' => Lead::STATUSES,
            'waiting' => ['enquiries' => Lead::where('status', 'new')->count(), 'testimonials' => Testimonial::where('is_published', false)->count()],
        ];
    }

    private function summary(array $type, Model $r): array
    {
        $on = (bool) $r->{$type['switch']};

        return [
            'id' => $r->getKey(), 'title' => (string) data_get($r, $type['title']), 'on' => $on,
            'updated_at' => $r->updated_at?->toIso8601String(),
            'public_url' => $on && isset($type['public']) ? $type['public']($r) : null,
        ];
    }

    private function rows(Request $request): array
    {
        $type = $this->type($request);
        $q = trim($request->string('q')->value());
        $query = $type['model']::query()->with($type['with'] ?? [])
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => array_map(fn ($col) => $x->orWhere($col, 'like', "%$q%"), $type['search'])))
            ->when(in_array($request->input('show'), ['live', 'hidden'], true), fn ($w) => $w->where($type['switch'], $request->input('show') === 'live'));
        foreach ($type['order'] ?? [] as $col) {
            $query->orderBy($col);
        }
        if (! isset($type['order'])) {
            $query->sorted();
        }
        $page = $query->paginate(50, page: max(1, $request->integer('page', 1)));
        $show = function ($name, $v) {
            return match (true) {
                $name === 'image' => Text::upload($v),
                $v instanceof \DateTimeInterface => $v->format('Y-m-d'),
                default => $v,
            };
        };

        return [
            'rows' => collect($page->items())->map(fn ($r) => $this->summary($type, $r) + [
                'columns' => (object) collect($type['columns'])->map(fn ($l, $c) => $show($c, data_get($r, $c)))->all(),
            ]),
            'page' => $page->currentPage(), 'pages' => $page->lastPage(), 'total' => $page->total(),
        ];
    }

    private function values(array $type, Model $r): array
    {
        $values = [];
        foreach ($type['fields'] as $name => $f) {
            if (($f['type'] ?? 'text') !== 'image') {
                $values[$name] = $r->$name instanceof \DateTimeInterface ? $r->$name->format('Y-m-d') : $r->$name;
            }
        }

        return $values;
    }

    private function record(Request $request): array
    {
        $type = $this->type($request);
        $r = $this->find($request, $type);
        $images = array_filter($type['fields'], fn ($f) => ($f['type'] ?? '') === 'image');

        return ['record' => $this->summary($type, $r) + [
            'values' => $this->values($type, $r),
            'images' => (object) collect($images)->map(fn ($f, $name) => Text::upload($r->$name))->all(),
        ]];
    }

    private function save(Request $request): array
    {
        $type = $this->type($request);
        $request->validate(['values' => 'present|array', 'images' => 'array', 'images.*.data' => 'required|string', 'remove' => 'array', 'remove.*' => 'string', 'seen' => 'nullable|string']);
        $new = ! $request->filled('id');
        if ($new && $type['key'] === 'schools') {
            throw ValidationException::withMessages(['id' => 'Register schools in the console. The website shows that list.']);
        }
        $r = $new ? new $type['model'] : $this->find($request, $type);
        if (! $new && $request->filled('seen') && $request->input('seen') !== $r->updated_at?->toIso8601String()) {
            abort($this->no(409, 'changed', 'Someone changed this while you were editing. Open it again to see the latest.'));
        }

        // What was not sent stays as it is. A new record starts with the form's own starting values.
        $start = $new ? collect($type['fields'])->map(fn ($f, $n) => $this->field($n, $f)['default'])->filter(fn ($v) => $v !== null)->all() : $this->values($type, $r);
        $input = array_merge($start, Arr::only($request->input('values'), array_keys($type['fields'])));
        $pictures = array_keys(array_filter($type['fields'], fn ($f) => ($f['type'] ?? '') === 'image'));
        $input = Arr::except($input, $pictures);
        foreach (array_intersect($request->input('remove', []), $pictures) as $name) {
            $input["remove_$name"] = true;
        }

        $files = [];
        try {
            foreach (Arr::only($request->input('images', []), $pictures) as $name => $image) {
                $data = base64_decode($image['data'], true);
                if ($data === false || $data === '' || strlen($data) > self::PICTURE_LIMIT) {
                    throw ValidationException::withMessages([$name => 'Choose a JPG, PNG or WebP picture of up to 5 MB.']);
                }
                $path = tempnam(sys_get_temp_dir(), 'vsw');
                file_put_contents($path, $data);
                $files[$name] = new UploadedFile($path, $name, null, null, true);
            }
            Records::save(Request::create('/', 'POST', $input, [], $files), $type, $r);
        } finally {
            foreach ($files as $file) {
                @unlink($file->getPathname());
            }
        }

        return $this->summary($type, $r->refresh());
    }

    private function turn(Request $request): array
    {
        $type = $this->type($request);
        $request->validate(['on' => 'required|boolean']);
        $r = $this->find($request, $type);
        $r->update([$type['switch'] => $request->boolean('on')]);

        return $this->summary($type, $r);
    }

    private function remove(Request $request): array
    {
        $type = $this->type($request);
        if ($type['key'] === 'schools') {
            throw ValidationException::withMessages(['id' => 'Hide the school instead, or remove it from the console\'s list.']);
        }
        Records::delete($this->find($request, $type));

        return [];
    }

    private function settings(): array
    {
        return ['values' => collect($this->settingGroups())->collapse()->map(fn ($f, $name) => Setting::read($name))];
    }

    private function saveSettings(Request $request): array
    {
        $rules = Arr::only(Registry::settingRules(), array_keys(array_merge(...array_values($this->settingGroups()))));
        $sent = Arr::only((array) $request->input('values'), array_keys($rules));
        foreach (Validator::make($sent, Arr::only($rules, array_keys($sent)))->validate() as $key => $value) {
            Setting::put($key, $value);
        }

        return $this->settings();
    }

    private function enquiries(Request $request): array
    {
        $page = Lead::search($request->string('q')->value(), $request->string('status')->value())->paginate(25, page: max(1, $request->integer('page', 1)));

        return [
            'rows' => collect($page->items())->map($this->lead(...)), 'page' => $page->currentPage(), 'pages' => $page->lastPage(), 'total' => $page->total(),
            'totals' => (object) Lead::selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status')->all(),
        ];
    }

    private function lead(Lead $lead): array
    {
        return $lead->only(['id', 'kind', 'status', 'name', 'school', 'role', 'phone', 'email', 'location', 'students', 'message', 'notes'])
            + ['created_at' => $lead->created_at?->toIso8601String()];
    }

    private function enquiry(Request $request): array
    {
        return ['enquiry' => $this->lead(Lead::findOrFail($request->integer('id')))];
    }

    private function saveEnquiry(Request $request): array
    {
        $lead = Lead::findOrFail($request->integer('id'));
        $lead->update($request->validate(['status' => ['required', Rule::in(array_keys(Lead::STATUSES))], 'notes' => 'nullable|string|max:5000']));

        return ['enquiry' => $this->lead($lead)];
    }

    private function deleteEnquiry(Request $request): array
    {
        Lead::findOrFail($request->integer('id'))->delete();

        return [];
    }
}
