<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\User;

class AuthController extends Controller
{
    

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function editProfile()
    {
        $user = Auth::user();
        if (!$user) {
            $user = (object)[
                'name' => session('demo_name', 'Habib Admin'),
                'email' => session('demo_email', 'admin@petcare.com'),
                'phone' => session('demo_phone', '08123456789'),
                'role' => 'Administrator',
                'profile_photo' => session('demo_profile_photo', null)
            ];
        }
        return view('profile.edit', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $user->name = $request->input('name');
            $user->email = $request->input('email');
            $user->phone = $request->input('phone');
            if ($request->filled('password')) {
                $user->password = bcrypt($request->input('password'));
            }
            $user->save();
            return back()->with('success', 'Profil berhasil diperbarui.');
        }
        
        // Dummy logic if not logged in
        session([
            'demo_name' => $request->input('name'),
            'demo_email' => $request->input('email'),
            'demo_phone' => $request->input('phone')
        ]);
        return back()->with('success', 'Profil berhasil diperbarui. (Mode Demo)');
    }

    public function updateProfilePhoto(Request $request)
    {
        $request->validate([
            'profile_photo' => 'required|image|max:2048',
        ]);

        $file = $request->file('profile_photo');
        $path = $file->store('profile_photos', 'public');

        if (Auth::check()) {
            $user = Auth::user();
            $user->profile_photo = $path;
            $user->save();
            return back()->with('success', 'Foto profil berhasil diperbarui.');
        }

        // Dummy logic if not logged in
        session(['demo_profile_photo' => $path]);
        return back()->with('success', 'Foto profil berhasil diperbarui. (Mode Demo)');
    }
}
