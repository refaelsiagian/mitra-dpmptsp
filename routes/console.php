<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Auto-close projects that have reached their closing_at date
\Illuminate\Support\Facades\Schedule::call(function () {
    \App\Models\Project::where('status', '!=', 'closed')
        ->whereNotNull('closing_at')
        ->where('closing_at', '<=', now())
        ->update(['status' => 'closed']);
})->everyMinute();
