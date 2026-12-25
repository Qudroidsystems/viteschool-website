<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeadController extends Controller
{
    private function query(Request $request)
    {
        $q = trim((string) $request->query('q'));

        return Lead::latest()
            ->when(isset(Lead::STATUSES[$request->query('status')]), fn ($w) => $w->where('status', $request->query('status')))
            ->when($q !== '', fn ($w) => $w->where(fn ($x) => $x->where('name', 'like', "%$q%")->orWhere('school', 'like', "%$q%")->orWhere('phone', 'like', "%$q%")->orWhere('email', 'like', "%$q%")));
    }

    public function index(Request $request)
    {
        return view('admin.leads', [
            'leads' => $this->query($request)->paginate(25)->withQueryString(),
            'totals' => Lead::selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status'),
        ]);
    }

    public function show(Lead $lead)
    {
        return view('admin.lead', compact('lead'));
    }

    public function update(Request $request, Lead $lead)
    {
        $lead->update($request->validate(['status' => ['required', Rule::in(array_keys(Lead::STATUSES))], 'notes' => 'nullable|string|max:5000']));

        return back()->with('ok', 'Enquiry saved.');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();

        return redirect()->route('admin.leads')->with('ok', 'Enquiry deleted.');
    }

    public function export(Request $request)
    {
        $rows = $this->query($request)->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            $cols = ['created_at', 'kind', 'status', 'name', 'school', 'role', 'phone', 'email', 'location', 'students', 'message', 'notes'];
            fputcsv($out, $cols, escape: '');
            foreach ($rows as $r) {
                // A leading = + - @ would run as a formula in Excel.
                fputcsv($out, array_map(fn ($c) => preg_replace('/^(?=[=+\-@\t\r])/', "'", (string) $r->$c), $cols), escape: '');
            }
            fclose($out);
        }, 'enquiries-'.today()->toDateString().'.csv', ['Content-Type' => 'text/csv']);
    }
}
