<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        /** @var User $user */
        $user = User::query()->findOrFail(Auth::id());

        $myDonations = Donation::query()
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->with('hospital')
            ->get();

        $stats = [
            'donations_total' => Donation::query()->where('user_id', $user->id)->count(),
            'donations_completed' => Donation::query()->where('user_id', $user->id)->where('status', 'completed')->count(),
            'active_request' => Donation::query()
                ->where('user_id', $user->id)
                ->whereIn('status', Donation::IN_PROGRESS_STATUSES)
                ->exists(),
        ];

        return view('user.dashboard', compact('user', 'stats', 'myDonations'));
    }
}
