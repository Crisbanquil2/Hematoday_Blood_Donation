<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Hospital;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'donors' => User::query()->where('role', 'donor')->count(),
            'hospitals' => Hospital::query()->count(),
            'requests_open' => Donation::query()->whereIn('status', ['pending', 'finding'])->count(),
            'donations_year' => Donation::query()->where('status', 'completed')->whereYear('donation_date', now()->year)->count(),
        ];

        $chartMonths = [];
        for ($m = 1; $m <= 12; $m++) {
            $chartMonths[] = Donation::query()
                ->where('status', 'completed')
                ->whereYear('donation_date', now()->year)
                ->whereMonth('donation_date', $m)
                ->count();
        }

        $recentRequests = Donation::query()
            ->with(['user', 'hospital'])
            ->whereIn('status', Donation::REQUEST_STATUSES)
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'chartMonths', 'recentRequests'));
    }
}
