<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Registry;
use App\Http\Controllers\Controller;
use App\Models\Download;
use App\Models\Lead;
use App\Models\School;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Support\ConsoleKey;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function home()
    {
        return view('admin.home', [
            'counts' => [
                ['New enquiries', Lead::where('status', 'new')->count(), route('admin.leads', ['status' => 'new'])],
                ['Testimonials to review', Testimonial::where('is_published', false)->count(), route('admin.list', ['testimonials', 'show' => 'hidden'])],
                ['Schools shown', School::live()->count(), route('admin.list', 'schools')],
                ['App downloads', (int) Download::sum('hits'), route('admin.list', 'downloads')],
            ],
            'leads' => Lead::latest()->limit(6)->get(),
            'todo' => array_filter([
                ! Setting::read('email') ? ['Add your email address', route('admin.settings')] : null,
                ! Setting::read('whatsapp') ? ['Add your WhatsApp number', route('admin.settings')] : null,
                ! Setting::read('notify_email') ? ['Choose who gets new enquiries by email', route('admin.settings')] : null,
                Testimonial::live()->doesntExist() ? ['Ask a school for a testimonial', route('admin.list', 'schools')] : null,
                Download::live()->doesntExist() ? ['Add the first app download', route('admin.create', 'downloads')] : null,
                School::live()->whereNull('logo')->exists() ? ['Upload the missing school logos', route('admin.list', 'schools')] : null,
            ]),
        ]);
    }

    public function settings()
    {
        return view('admin.settings', ['groups' => Registry::settings()]);
    }

    public function saveSettings(Request $request)
    {
        foreach ($request->validate(Registry::settingRules()) as $key => $value) {
            Setting::put($key, $value);
        }

        return back()->with('ok', 'Settings saved.');
    }

    /** Shown once. Making another one ends the connection that used the last. */
    public function connectConsole()
    {
        return back()->with('code', ConsoleKey::newCode());
    }

    public function disconnectConsole()
    {
        ConsoleKey::forget();

        return back()->with('ok', 'The console can no longer change this website.');
    }
}
