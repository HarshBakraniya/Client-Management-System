<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            if (auth()->user()->account_status === 'suspended') {
                Auth::logout();
                return back()->withErrors(['email' => 'This account has been suspended. Contact support.']);
            }

            $request->session()->regenerate();

            if (auth()->user()->role === 'superadmin') {
                return redirect('/superadmin/dashboard');
            }

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors(['email' => 'Invalid email or password.'])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'company_name' => 'nullable|string|max:150',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $code = (string) random_int(100000, 999999);

        session([
            'pending_registration' => [
                'name' => $validated['name'],
                'company_name' => $validated['company_name'] ?? null,
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'code' => $code,
                'expires_at' => now()->addSeconds(90)->timestamp,
            ],
        ]);

        return redirect()->route('verify.show');
    }

    public function showVerify()
    {
        $pending = session('pending_registration');

        if (!$pending) {
            return redirect()->route('register');
        }

        return view('auth.verify', ['demoCode' => $pending['code'], 'expiresAt' => $pending['expires_at']]);
    }

    public function verifyCode(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $pending = session('pending_registration');

        if (!$pending) {
            return redirect()->route('register')->withErrors(['code' => 'Session expired. Please register again.']);
        }

        if (now()->timestamp > $pending['expires_at']) {
            session()->forget('pending_registration');
            return redirect()->route('register')->withErrors(['code' => 'Code expired. Please register again.']);
        }

        if ($request->code !== $pending['code']) {
            return back()->withErrors(['code' => 'Incorrect code. Please try again.']);
        }

        // Correct + within time — create the real account now
        $user = User::create([
            'name' => $pending['name'],
            'company_name' => $pending['company_name'],
            'email' => $pending['email'],
            'password' => $pending['password'],
            'role' => 'admin',
        ]);

        session()->forget('pending_registration');
        Auth::login($user);

        return redirect('/dashboard');
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}

