<?php

use App\Jobs\CompileDailyMetrics;
use App\Jobs\ComputeFunnels;
use App\Jobs\ProcessEventBatch;
use App\Jobs\RebuildDailyAggregates;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Schedule::job(new ProcessEventBatch)
    ->everyMinute();


Schedule::job(new RebuildDailyAggregates)
    ->hourly()
    ->withoutOverlapping();

Schedule::job(new ComputeFunnels)
    ->daily()
    ->withoutOverlapping();