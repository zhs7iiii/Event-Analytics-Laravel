<?php

namespace App\Jobs;

use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

class ProcessEvent implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public string $hash)
    {

    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $event = DB::table('raw_events')
            ->where('hash', $this->hash)
            ->first();

        if (!$event) {
            return;
        }

        $this->aggregate_daily($event);
    }

    public function aggregate_daily(object $event)
    {
        $date = Carbon::parse($event->occurred_at)->toDateString();

        DB::table('events_daily_agg')->upsert(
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
