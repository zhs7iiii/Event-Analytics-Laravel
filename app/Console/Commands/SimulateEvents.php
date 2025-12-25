<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SimulateEvents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'events:simulate
    {--users=1000 : Number of users}
    {--days=30 : Number of days to simulate}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Simulate user events';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $usersCount = (int) $this->option('users');
        $days = (int) $this->option('days');
        
        $this->info("Simulating {$usersCount} users over {$days} days");

        $users = collect(range(1,$usersCount))->map(fn() => [
            'id' => (string) Str::uuid(),
            'type' => $this->randomUserType()
        ]);

        $startDate = now()->subDays($days);
        foreach(range(1,$days) as $day){
            $date = $startDate->copy()->addDays($day);
            $count=1;

            foreach($users as $user){
                if(! $this->isUserActive($user['type'])){
                    continue;
                }

                $this->simulateSession($user,$date);
                $this->output->write("\ruser# {$count}");
                $count = $count+1;
            }
            $this->info("Day {$day} simulated..");
        }
        $this->info('Simulation complete.');
    }

    private function simulateSession(array $user, Carbon $date){
        $sessionEvents = [
            'page_view',
            'page_view',
        ];

        if(rand(1,100) <= 30){
            $sessionEvents[] = 'user_signup';
        }
        if(rand(1,100) <= 10){
            $sessionEvents[] = 'purchase';
        }

        foreach($sessionEvents as $event){
            $this->sendEvent($event, $user['id'], $date);
        }
    }

    private function sendEvent(string $event, string $user_id, Carbon $date){
        Http::post(config('app.url').'/api/events',[
            'event' => $event,
            'user_id' => $user_id,
            'properties' => [
                'device' => collect(['mobile', 'desktop'])->random(),
            ],
            'timestamp' => $this->randomTime($date)->toIso8601String()
        ]);
    }

    private function randomTime(Carbon $date):Carbon{
        return $date->copy()->setTime(
            rand(0,23),
            rand(0,59),
            rand(0,59)
        );
    }
    private function randomUserType() : string{
        return collect([
            'casual',
            'regular',
            'power'
        ])->random();
    }

    private function isUserActive(string $type):bool{
        return match($type){
            'casual' => rand(1,100) <= 30,
            'regular' => rand(1,100) <= 60,
            'power' => rand(1,100) <= 90,
        };
    }
}
