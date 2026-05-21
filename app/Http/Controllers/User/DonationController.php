<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Hospital;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function create(Request $request): View
    {
        $user = $this->currentDonor();
        $userId = $user->id;

        $hospitals = Hospital::query()->orderBy('name')->get();

        $selectedHospitalId = $request->integer('hospital_id') ?: $request->integer('hospital') ?: null;

        $activeRequest = $this->latestRequestForUser($userId);

        $canSchedule = $user->identificationComplete() && $user->medicalScreeningComplete();
        $hasActiveRequest = Donation::query()
            ->where('user_id', $userId)
            ->whereIn('status', Donation::IN_PROGRESS_STATUSES)
            ->exists();

        return view('user.donations.create', compact(
            'user',
            'hospitals',
            'selectedHospitalId',
            'activeRequest',
            'canSchedule',
            'hasActiveRequest',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $this->currentDonor();
        $userId = $user->id;

        if (! $user->identificationComplete() || ! $user->medicalScreeningComplete()) {
            return redirect()
                ->route('user.donations.create')
                ->withErrors(['form' => 'Complete Identification and Medical history before scheduling.']);
        }

        $hasActive = Donation::query()
            ->where('user_id', $userId)
            ->whereIn('status', Donation::IN_PROGRESS_STATUSES)
            ->exists();

        if ($hasActive) {
            return redirect()
                ->route('user.donations.create')
                ->withErrors(['form' => 'You already have a request under review. Check your status on the right.']);
        }

        $data = $request->validate([
            'hospital_id' => [
                'required',
                Rule::exists('hospitals', 'id')->where(fn ($q) => $q->where('is_active', true)),
            ],
            'donation_date' => ['required', 'date', 'after_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        Donation::query()->create([
            'user_id' => $userId,
            'hospital_id' => $data['hospital_id'],
            'donation_date' => $data['donation_date'],
            'notes' => $data['notes'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('user.donations.create')
            ->with('status', 'Donation request submitted. Staff will review your identification and medical history.');
    }

    private function currentDonor(): User
    {
        /** @var User $user */
        $user = User::query()->findOrFail(Auth::id());

        return $user;
    }

    private function latestRequestForUser(int $userId): ?Donation
    {
        $request = Donation::query()
            ->with('hospital')
            ->where('user_id', $userId)
            ->whereIn('status', Donation::REQUEST_STATUSES)
            ->latest('id')
            ->first();

        if ($request !== null && (int) $request->user_id !== $userId) {
            return null;
        }

        return $request;
    }
}
