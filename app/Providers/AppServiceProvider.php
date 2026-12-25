<?php

namespace App\Providers;

use App\Models\Lead;
use App\Models\Page;
use App\Models\Plan;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Schema::defaultStringLength(191); // older MySQL and MariaDB index limit
        Paginator::defaultView('partials.pager');
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        View::composer('layouts.site', fn ($view) => $view->with([
            'hasPlans' => Plan::live()->exists(),
            'hasNews' => Post::live()->exists(),
            'footPages' => Page::live()->sorted()->get(),
            'site' => fn (string $key, ?string $default = null) => Setting::read($key, $default),
        ]));
        View::composer('layouts.admin', fn ($view) => $view->with([
            'newLeads' => Lead::where('status', 'new')->count(),
            'waiting' => Testimonial::where('is_published', false)->count(),
        ]));
    }
}
