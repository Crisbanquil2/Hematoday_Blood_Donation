<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthGuards
{
    public static function logoutDonor(): void
    {
        Auth::guard('donor')->logout();
    }

    public static function logoutAdmin(): void
    {
        Auth::guard('admin')->logout();
    }

    public static function logoutAll(Request $request): void
    {
        self::logoutDonor();
        self::logoutAdmin();
        Auth::guard('web')->logout();

        $request->session()->forget('url.intended');
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    public static function donorLoggedIn(): bool
    {
        return Auth::guard('donor')->check();
    }

    public static function adminLoggedIn(): bool
    {
        return Auth::guard('admin')->check();
    }

    public static function donorUser(): ?User
    {
        return Auth::guard('donor')->user();
    }

    public static function adminUser(): ?User
    {
        return Auth::guard('admin')->user();
    }
}
