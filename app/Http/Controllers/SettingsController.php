<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = DB::table('settings')->pluck('value', 'key');
        return view('settings.index', compact('settings'));
    }

    public function updateAccount(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Account updated successfully.');
    }

    public function users()
    {
        if (auth()->user()->role === 'petugas') abort(403);
        
        $user = auth()->user();
        $query = User::with('upt')->withCount('devices');
        
        if ($user->role === 'upt') {
            $query->where('upt_id', $user->upt_id);
        }

        $users = $query->get();
        return view('settings.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        if (auth()->user()->role === 'petugas') abort(403);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:petugas,upt,kanwil',
            'upt_id' => 'nullable|exists:u_p_t_s,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => $request->role,
            'upt_id' => $request->upt_id,
        ]);

        return back()->with('success', 'Akun real berhasil dibuat.');
    }

    public function resetDevices($id)
    {
        if (auth()->user()->role === 'petugas') abort(403);
        
        \App\Models\UserDevice::where('user_id', $id)->delete();
        
        return back()->with('success', 'User devices have been reset successfully.');
    }

    public function updateApp(Request $request)
    {
        if (auth()->user()->role !== 'kanwil') {
            abort(403);
        }

        // Handle Logo Upload
        if ($request->hasFile('app_logo')) {
            $path = $request->file('app_logo')->store('branding', 'public');
            DB::table('settings')->updateOrInsert(
                ['key' => 'app_logo'],
                ['value' => $path, 'updated_at' => now()]
            );
        }

        foreach ($request->except(['_token', 'app_logo']) as $key => $value) {
            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                ['value' => $value, 'updated_at' => now()]
            );
        }

        return back()->with('success', 'Application settings updated successfully.');
    }
}
