<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Support\Activity;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DonorRequestManageController extends Controller
{
    public function index(): View
    {
        $requests = Donation::query()
            ->with(['user', 'hospital'])
            ->whereIn('status', Donation::REQUEST_STATUSES)
            ->latest()
            ->paginate(15);

        return view('admin.requests.index', compact('requests'));
    }

    public function show(Donation $donation): View
    {
        $donation->load(['user', 'hospital']);

        abort_unless(in_array($donation->status, Donation::REQUEST_STATUSES, true), 404);

        return view('admin.requests.show', ['request' => $donation]);
    }

    public function approve(Donation $donation): RedirectResponse
    {
        return $this->updateStatus($donation, 'approved', 'donation.approved');
    }

    public function reject(Donation $donation): RedirectResponse
    {
        return $this->updateStatus($donation, 'rejected', 'donation.rejected');
    }

    public function finding(Donation $donation): RedirectResponse
    {
        return $this->updateStatus($donation, 'finding', 'donation.finding');
    }

    private function updateStatus(Donation $donation, string $status, string $action): RedirectResponse
    {
        abort_unless(in_array($donation->status, Donation::REQUEST_STATUSES, true), 404);

        $donation->update(['status' => $status]);

        Activity::record($action, $donation);

        return redirect()
            ->route('admin.requests.index')
            ->with('status', 'Request marked as '.$status.'.');
    }
}
