<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Constraint\IsEmpty;

class ProcessEventBatch implements ShouldQueue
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

    public int $batchSize = 1000;
    public function handle(): void
    {
        DB::transaction(function () {
            $events = DB::table('raw_events')
                ->whereNull('processed_at')
                ->orderBy(column: 'occurred_at')
                ->limit($this->batchSize)
                ->lockForUpdate()
                ->get();

            if (empty($events)) {
                return;
            }

            foreach ($events as $event) {
                $this->aggregate_daily($event);
            }

            DB::table('raw_events')
                ->whereIn('id', $events->pluck('id'))
                ->update([
                    'processed_at' => now()
            ]);

            

        });
    }

    public function aggregate_daily(object $event)
    {
        $date = date('Y-m-d',strtotime($event->occurred_at));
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

        DB::table('daily_active_users')
            ->insertOrIgnore([
                'date' => $date,
                'user_id' => $event->user_id,
                'created_at' => now(),
                'updated_at' => now()
            ]);

        DB::table('dirty_dates')->updateOrInsert(
                ['date' => $date],
                ['marked_at' => now()]
            );
    }
}
