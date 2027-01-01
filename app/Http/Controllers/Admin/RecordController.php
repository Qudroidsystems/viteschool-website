<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Records;
use App\Admin\Registry;
use App\Http\Controllers\Controller;
use App\Support\ConsoleSchools;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** List, add, edit, show/hide and delete for every kind of record in App\Admin\Registry. */
class RecordController extends Controller
{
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
        Records::guardOwner($record, false);
        $record->update([$type['switch'] => ! $record->{$type['switch']}]);

        return back()->with('ok', ucfirst($type['one']).($record->{$type['switch']} ? ' is now on.' : ' is now off.'));
    }

    public function destroy(string $key, int $id)
    {
        $type = $this->type($key);
        $record = $type['model']::findOrFail($id);
        Records::delete($record);

        return redirect()->route('admin.list', $key)->with('ok', ucfirst($type['one']).' deleted.');
    }

    public function refreshSchools()
    {
        $problem = ConsoleSchools::tryRefresh();

        return back()->with($problem ? 'bad' : 'ok', $problem ? $problem.' The website keeps showing the schools it has.' : 'The schools are up to date with the console.');
    }

    private function save(Request $request, array $type, Model $record, string $done)
    {
        Records::save($request, $type, $record);

        return redirect()->route('admin.list', $type['key'])->with('ok', ucfirst($type['one'])." $done.");
    }
}
