<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        $settings = \Illuminate\Support\Facades\DB::table('settings')->pluck('value', 'key');
        return view('auth.login', compact('settings'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        $credentials = $request->only('email', 'password');
        $deviceId = $request->input('device_id');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Check Device Limit (Only for Petugas role)
            if ($user->role === 'petugas' && $deviceId) {
                $devices = \App\Models\UserDevice::where('user_id', $user->id)->get();
                $isRegistered = $devices->where('device_id', $deviceId)->first();

                if (!$isRegistered && $devices->count() >= 2) {
                    Auth::logout();
                    return back()->withErrors(['email' => 'Batas maksimal 2 perangkat telah tercapai. Silakan gunakan perangkat yang sudah terdaftar.']);
                }

                \App\Models\UserDevice::updateOrInsert(
                    ['user_id' => $user->id, 'device_id' => $deviceId],
                    ['last_seen_at' => now(), 'updated_at' => now()]
                );
            }

            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
