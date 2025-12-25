<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class EventIngestionController extends Controller
{
    public function create(){
        return view('create');
    }
    public function store(){
        //validate
        $validated = request()->validate([
            'event' => ['required'],
            'user_id' => ['required'],
            'properties' => ['nullable','array'],
            'timestamp' => ['required','date']
        ]);

        $hash = sha1(
    $validated['event'].
            $validated['user_id'].
            $validated['timestamp']);

        DB::table('raw_events')->insertOrIgnore([
            'event_name' => $validated['event'],
            'user_id' => $validated['user_id'],
            'properties' => json_encode($validated['properties'] ?? []),
            'occurred_at' => Carbon::parse($validated['timestamp']),
            'created_at' => now(),
            'hash' => $hash
        ]);
        
        // ProcessEvent::dispatch($hash);
        
        return response()->json(['status' => "ok"], 201);
    }
}
