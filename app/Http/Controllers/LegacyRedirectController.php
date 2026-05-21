<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use App\Support\AuthGuards;
use Illuminate\Http\RedirectResponse;

class LegacyRedirectController extends Controller
{
    public function dashboard(): RedirectResponse
    {
        if (AuthGuards::donorLoggedIn()) {
            return redirect()->route('user.dashboard');
        }

        if (AuthGuards::adminLoggedIn()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('login');
    }

    public function profile(): RedirectResponse
    {
        if (AuthGuards::donorLoggedIn()) {
            return redirect()->route('user.profile.edit');
        }

        if (AuthGuards::adminLoggedIn()) {
            return redirect()->route('admin.account');
        }

        return redirect()->route('login');
    }

    public function identification(): RedirectResponse
    {
        return $this->donorOnly('user.identification.edit');
    }

    public function medical(): RedirectResponse
    {
        return $this->donorOnly('user.medical.edit');
    }

    public function schedule(): RedirectResponse
    {
        return $this->donorOnly('user.donations.create');
    }

    public function hospitals(): RedirectResponse
    {
        return $this->donorOnly('user.hospitals.index');
    }

    public function hospitalShow(Hospital $hospital): RedirectResponse
    {
        if (AuthGuards::donorLoggedIn()) {
            return redirect()->route('user.hospitals.show', $hospital);
        }

        if (AuthGuards::adminLoggedIn()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('login');
    }

    private function donorOnly(string $donorRoute): RedirectResponse
    {
        if (AuthGuards::donorLoggedIn()) {
            return redirect()->route($donorRoute);
        }

        if (AuthGuards::adminLoggedIn()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('login');
    }
}
