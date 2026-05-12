<?php

namespace App\Http\Controllers;

use App\Models\Guard;
use App\Models\GuardTrack;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'petugas') {
            return redirect()->route('panic');
        }

        $settings = \Illuminate\Support\Facades\DB::table('settings')->pluck('value', 'key');
        return view('dashboard', compact('settings'));
    }

    public function getGuards()
    {
        $user = auth()->user();
        $query = Guard::query();

        if ($user->role !== 'kanwil') {
            $query->where('upt_id', $user->upt_id);
        }

        return response()->json($query->get());
    }

    public function updateLocation(Request $request)
    {
        $request->validate([
            'guard_id' => 'required|exists:guards,id',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'accuracy' => 'nullable|numeric',
        ]);

        $guard = Guard::find($request->guard_id);
        $guard->update([
            'current_lat' => $request->lat,
            'current_lng' => $request->lng,
            'accuracy' => $request->accuracy,
            'last_seen_at' => now(),
            'status' => 'online',
        ]);

        GuardTrack::create([
            'guard_id' => $guard->id,
            'lat' => $request->lat,
            'lng' => $request->lng,
            'accuracy' => $request->accuracy,
            'recorded_at' => now(),
        ]);

        return response()->json(['status' => 'success']);
    }

    public function toggleEmergency(Request $request)
    {
        $request->validate(['guard_id' => 'required|exists:guards,id']);
        $guard = Guard::find($request->guard_id);
        
        $guard->status = ($guard->status === 'emergency') ? 'online' : 'emergency';
        $guard->save();

        return response()->json(['status' => 'success', 'new_status' => $guard->status]);
    }
}
