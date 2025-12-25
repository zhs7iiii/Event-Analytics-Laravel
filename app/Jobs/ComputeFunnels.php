<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;

class ComputeFunnels implements ShouldQueue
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
        foreach (config('funnels') as $funnelName => $config) {
            $this->computeFunnel($funnelName, $config);
        }
    }

    public function computeFunnel($name, $config)
    {
        $steps = $config['steps'];
        $windowDays = $config['window_days'];
        $startDate = now()->subDays($windowDays);
        info("window_days={$windowDays}\r\nstart_date={$startDate}");
        // Step 1 users
        $stepUsers = DB::table('raw_events')
            ->where('event_name', $steps[0])
            ->whereDate('occurred_at', '>=', $startDate)
            ->select('user_id', 'occurred_at')
            ->get()
            ->groupBy('user_id');
        info("stepUsers=",[
            'stepUsers' => $stepUsers->toArray()
        ]);
        $results = [
            $steps[0] => count($stepUsers)
        ];

        $currentUsers = $stepUsers;

        for ($i = 1; $i < count($steps); $i++) {
            $eventName = $steps[$i];
            $nextUsers = [];
            foreach ($currentUsers as $userId => $events) {
                $firstStepTime = $events->min('occurred_at');
                $hasNextStep = DB::table('raw_events')
                    ->where('user_id', $userId)
                    ->where('event_name', $eventName)
                    ->where('occurred_at', '>', $firstStepTime)
                    ->exists();
                if ($hasNextStep) {
                    $nextUsers[$userId] = true;
                }
            }

            $results[$eventName] = count($nextUsers);
            $currentUsers = $nextUsers;
        }

        info("RESULTS=",$results);
        $this->storeResults($name, $results);

    }

    public function storeResults(string $funnel, array $results)
    {
        $date = now()->toDateString();
        foreach ($results as $step => $count) {
            info("STEP:{$step}");
            info("\nCOUNT:{$count}");

            DB::table('funnels_result')
                ->upsert(
                    [
                        [
                        'funnel' => $funnel,
                        'date' => $date,
                        'step' => $step,
                        'users' => $count,
                        'created_at' => now(),
                        'updated_at' => now()
                        ]
                    ],
                    ['funnel', 'date', 'step'],
                    ['users','updated_at']
                );
        }
    }
}
