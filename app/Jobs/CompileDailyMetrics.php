<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

class CompileDailyMetrics implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // $dates = collect(
        //     \Carbon\CarbonPeriod::create('2025-10-19', '2025-12-19')
        // )->map(fn($date) => $date->toDateString())
        //     ->toArray();

        // DB::table('dirty_dates')->insert(collect($dates)->map(fn($date)=>[
        //     'date' => $date,
        //     'marked_at' => now()
        // ])->toArray());

        // return;


        $dates = DB::table('dirty_dates')->pluck('date');
        foreach ($dates as $date) {
            $this->rebuildDailyAgg2($date);
            DB::table('dirty_dates')
                ->where('date', $date)
                ->delete();
        }
    }

    public function rebuildDailyAgg2(string $date)
    {
        DB::table('daily_active_users')
            ->whereDate('date', $date)
            ->delete();

        $events = DB::table('raw_events')
            ->select(
                DB::raw('DATE(occurred_at) as date'),
                'user_id'
            )
            ->whereDate('occurred_at', $date)
            ->groupBy('date', 'user_id')
            ->get();

        DB::table('daily_active_users')->insertOrIgnore(
            $events->map(fn($event) => [
                'date' => $event->date,
                'user_id' => $event->user_id,
                'created_at' => now(),
                'updated_at' => now(),
            ])->toArray()
        );
    }
}
