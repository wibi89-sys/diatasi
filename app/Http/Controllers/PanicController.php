<?php

namespace App\Http\Controllers;

use App\Models\PanicAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PanicController extends Controller
{
    public function index()
    {
        $settings = \Illuminate\Support\Facades\DB::table('settings')->pluck('value', 'key');
        return view('panic.index', compact('settings'));
    }

    public function trigger(Request $request)
    {
        if (auth()->user()->role !== 'petugas') {
            return response()->json(['status' => 'error', 'message' => 'Hanya petugas yang dapat menekan tombol darurat.'], 403);
        }

        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $alert = PanicAlert::create([
            'user_id' => Auth::id(),
            'lat' => $request->lat,
            'lng' => $request->lng,
            'status' => 'pending',
        ]);

        return response()->json([
            'status' => 'success',
            'alert_id' => $alert->id
        ]);
    }

    public function getActiveAlerts()
    {
        return response()->json(PanicAlert::with('user')->where('status', '!=', 'resolved')->get());
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'alert_id' => 'required|exists:panic_alerts,id',
            'status' => 'required|in:dispatched,handling,resolved',
        ]);

        $alert = PanicAlert::find($request->alert_id);
        $alert->status = $request->status;
        
        if ($request->status === 'resolved') {
            $alert->resolved_at = now();
        }
        
        $alert->save();

        return response()->json(['status' => 'success']);
    }
}
