<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsDonor
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = Auth::guard('donor')->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->isDonor()) {
            Auth::guard('donor')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors(['email' => 'This account is not a donor. Use Admin login for administrator accounts.']);
        }

        return $next($request);
    }
}
