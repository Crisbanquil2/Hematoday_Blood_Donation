<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\AuthGuards;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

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

        if (! Auth::guard('donor')->attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'These credentials do not match our records.'])->onlyInput('email');
        }

        $user = Auth::guard('donor')->user();

        if (! $user->isDonor()) {
            AuthGuards::logoutDonor();

            return back()->withErrors(['email' => 'This is an admin account. Please use Admin login.'])->onlyInput('email');
        }

        return redirect()->route('user.dashboard');
    }

    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'These credentials do not match our records.'])->onlyInput('email');
        }

        $user = Auth::guard('admin')->user();

        if (! $user->isAdmin()) {
            AuthGuards::logoutAdmin();

            return back()->withErrors(['email' => 'This is a donor account. Please use Donor login.'])->onlyInput('email');
        }

        return redirect()->route('admin.dashboard');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['nullable', 'string', 'max:32'],
            'blood_type' => ['required', 'string', 'max:8'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'blood_type' => $data['blood_type'],
            'password' => Hash::make($data['password']),
            'role' => 'donor',
        ]);

        return redirect()
            ->route('login')
            ->with('status', 'Account created. Please sign in with your email and password.');
    }

    public function showAdminRegister()
    {
        return view('auth.admin-register');
    }

    public function adminRegister(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'admin',
        ]);

        return redirect()
            ->route('admin.login')
            ->with('status', 'Admin account created. Please sign in with your email and password.');
    }

    public function logout(Request $request)
    {
        $portal = $request->string('portal')->toString();

        if ($portal === 'admin') {
            AuthGuards::logoutAdmin();

            return redirect()->route('home')->with('status', 'Admin signed out.');
        }

        if ($portal === 'all') {
            AuthGuards::logoutAll($request);

            return redirect()->route('home')->with('status', 'Signed out.');
        }

        AuthGuards::logoutDonor();

        return redirect()->route('home')->with('status', 'Donor signed out.');
    }
}
