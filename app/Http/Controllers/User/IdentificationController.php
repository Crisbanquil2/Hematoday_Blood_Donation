<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class IdentificationController extends Controller
{
    public function edit(): View
    {
        return view('user.identification', ['user' => $this->currentDonor()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_type' => ['required', 'string', 'max:64'],
            'id_number' => ['required', 'string', 'max:128'],
        ]);

        $user = $this->currentDonor();
        $user->fill($data);
        $user->save();

        return back()->with('status', 'Identification saved.');
    }

    private function currentDonor(): \App\Models\User
    {
        return \App\Models\User::query()->findOrFail(Auth::id());
    }
}
