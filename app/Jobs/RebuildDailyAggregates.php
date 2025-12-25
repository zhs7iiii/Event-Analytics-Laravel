<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

class RebuildDailyAggregates implements ShouldQueue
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
        $dates = DB::table('dirty_dates')->pluck('date');
        foreach ($dates as $date) {
            $this->rebuildDailyAgg2($date);
            DB::table('dirty_dates')
                ->where('date', $date)
                ->delete();
        }
    }

    public function rebuildDailyAgg(string $date)
    {
        DB::table('events_daily_agg')
            ->whereDate('date', $date)
            ->delete();

        $events = DB::table('raw_events')
            ->whereDate('occurred_at', $date)
            ->get();

        foreach ($events as $event) {
            DB::table(table: 'events_daily_agg')->upsert(
                [
                    [
                        'date' => $date,
                        'event_name' => $event->event_name,
                        'event_count' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                ],
                ['date', 'event_name'],
                [
                    'event_count' => DB::raw('event_count + 1'),
                    'updated_at',
                ]
            );
        }
    }

    public function rebuildDailyAgg2(string $date)
    {
        DB::table('events_daily_agg')
            ->whereDate('date', $date)
            ->delete();

        DB::table('daily_active_users')
            ->whereDate('date', $date)
            ->delete();

        $events = DB::table('raw_events')
            ->select(
                DB::raw('DATE(occurred_at) as date'),
                'event_name',
                DB::raw('COUNT(*) as event_count')
            )
            ->whereDate('occurred_at', $date)
            ->groupBy('date', 'event_name')
            ->get();

        // single bulk insert
        DB::table('events_daily_agg')->insert(
            $events->map(fn($event) => [
                'date' => $event->date,
                'event_name' => $event->event_name,
                'event_count' => $event->event_count,
                'created_at' => now(),
                'updated_at' => now(),
            ])->toArray()
        );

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
