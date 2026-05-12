<?php

namespace App\Http\Controllers;

use App\Models\PanicAlert;
use App\Models\GuardTrack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IncidentController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = PanicAlert::with(['user.upt'])->orderBy('created_at', 'desc');

        if ($user->role === 'upt') {
            $query->whereHas('user', function($q) use ($user) {
                $q->where('upt_id', $user->upt_id);
            });
        }

        $incidents = $query->paginate(15);
        $settings = DB::table('settings')->pluck('value', 'key');
        
        return view('incidents.index', compact('incidents', 'settings'));
    }

    public function show($id)
    {
        $incident = PanicAlert::with(['user.upt'])->findOrFail($id);
        
        // Get tracks for the guard around the time of the incident
        // 30 minutes before and after
        $startTime = $incident->created_at->subMinutes(30);
        $endTime = ($incident->resolved_at ? $incident->resolved_at->addMinutes(30) : now());

        $tracks = GuardTrack::where('guard_id', $incident->user_id) // Assuming user_id maps to guard_id in tracks
                           ->whereBetween('created_at', [$startTime, $endTime])
                           ->orderBy('created_at', 'asc')
                           ->get();

        $settings = DB::table('settings')->pluck('value', 'key');
        return view('incidents.show', compact('incident', 'tracks', 'settings'));
    }
}
