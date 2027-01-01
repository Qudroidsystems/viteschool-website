<?php

use App\Support\ConsoleSchools;
use Illuminate\Support\Facades\Schedule;

// Optional: without cron, the website looks for changes when someone opens a page with schools.
Schedule::command('schools:refresh')->everyTenMinutes()->withoutOverlapping(10)->when(fn () => ConsoleSchools::on());
