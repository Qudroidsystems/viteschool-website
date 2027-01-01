<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\RecordController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/features', 'features')->name('features');
    Route::get('/apps', 'apps')->name('apps');
    Route::get('/apps/{product:slug}', 'app')->name('app');
    Route::get('/download/{download}', 'download')->name('download')->whereNumber('download');
    Route::get('/schools', 'schools')->name('schools');
    Route::get('/schools/{school:slug}', 'school')->name('school');
    Route::get('/for/{who}', 'who')->name('for');
    Route::view('/offline-exams', 'site.offline')->name('offline');
    Route::view('/getting-started', 'site.start')->name('start');
    Route::view('/data-safety', 'site.safety')->name('safety');
    Route::get('/editions', 'editions')->name('editions');
    Route::get('/help', 'help')->name('help');
    Route::get('/help/{guide:slug}', 'guide')->name('guide');
    Route::get('/pricing', 'pricing')->name('pricing');
    Route::get('/news', 'news')->name('news');
    Route::get('/news/{post:slug}', 'post')->name('post');
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'sendLead')->name('contact.send')->middleware('throttle:6,10');
    Route::get('/share/{token}', 'share')->name('share');
    Route::post('/share/{token}', 'sendTestimonial')->name('share.send')->middleware('throttle:6,10');
    Route::get('/sitemap.xml', 'sitemap')->name('sitemap');
    Route::get('/p/{page:slug}', 'page')->name('page');
});

Route::prefix('admin')->group(function () {
    Route::get('login', [AuthController::class, 'show'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:20,1');

    Route::middleware(['auth', 'admin'])->name('admin.')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('password', [AuthController::class, 'password'])->name('password');
        Route::post('password', [AuthController::class, 'savePassword']);

        Route::get('/', [DashboardController::class, 'home'])->name('home');
        Route::middleware('admin:owner')->group(function () {
            Route::get('settings', [DashboardController::class, 'settings'])->name('settings');
            Route::post('settings', [DashboardController::class, 'saveSettings']);
            Route::post('settings/console', [DashboardController::class, 'connectConsole'])->name('console.connect');
            Route::delete('settings/console', [DashboardController::class, 'disconnectConsole'])->name('console.disconnect');
        });

        Route::get('enquiries', [LeadController::class, 'index'])->name('leads');
        Route::get('enquiries/export', [LeadController::class, 'export'])->name('leads.export');
        Route::get('enquiries/{lead}', [LeadController::class, 'show'])->name('lead');
        Route::put('enquiries/{lead}', [LeadController::class, 'update'])->name('lead.update');
        Route::delete('enquiries/{lead}', [LeadController::class, 'destroy'])->name('lead.delete');

        Route::post('schools/refresh', [RecordController::class, 'refreshSchools'])->name('schools.refresh')->middleware('throttle:10,1');

        Route::controller(RecordController::class)->prefix('manage/{key}')->whereNumber('id')->group(function () {
            Route::get('/', 'index')->name('list');
            Route::get('new', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('{id}', 'edit')->name('edit');
            Route::put('{id}', 'update')->name('update');
            Route::patch('{id}', 'toggle')->name('toggle');
            Route::delete('{id}', 'destroy')->name('delete');
        });
    });
});
