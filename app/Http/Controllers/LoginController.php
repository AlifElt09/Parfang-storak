<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create()
    {
        $this->ensureDemoUser();

        return view('auth.login');
    }

    public function store(Request $request)
    {
        $this->ensureDemoUser();

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect('/');
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    private function ensureDemoUser(): void
    {
        User::firstOrCreate(
            ['email' => 'test@example.app'],
            [
                'name' => 'Test User',
                'password' => 'logintest123',
                'email_verified_at' => now(),
            ]
        );
    }
}
