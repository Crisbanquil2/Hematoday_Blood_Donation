<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MedicalHistoryController extends Controller
{
    /** @var list<string> */
    public const QUESTION_KEYS = [
        'fever_recent',
        'medications',
        'tattoo_recent',
        'pregnancy',
        'chronic_illness',
    ];

    public function edit(): View
    {
        return view('user.medical-history', ['user' => $this->currentDonor()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [];
        foreach (self::QUESTION_KEYS as $key) {
            $rules[$key] = ['required', 'in:yes,no'];
        }

        $answers = $request->validate($rules);

        $user = $this->currentDonor();
        $user->medical_history = $answers;
        $user->save();

        return back()->with('status', 'Medical screening saved. Staff may contact you for follow-up.');
    }

    private function currentDonor(): \App\Models\User
    {
        return \App\Models\User::query()->findOrFail(Auth::id());
    }
}
