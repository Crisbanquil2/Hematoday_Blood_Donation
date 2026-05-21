<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonorController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();

        $donors = User::query()
            ->where('role', 'donor')
            ->when($q, fn ($query) => $query->where(function ($inner) use ($q) {
                $inner->where('name', 'like', '%'.$q.'%')
                    ->orWhere('email', 'like', '%'.$q.'%')
                    ->orWhere('blood_type', 'like', '%'.$q.'%');
            }))
            ->withCount('donations')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.donors.index', compact('donors', 'q'));
    }

    public function show(User $donor): View
    {
        abort_unless($donor->role === 'donor', 404);

        $donor->load(['donations' => fn ($q) => $q->latest()->with('hospital')->take(20)]);

        return view('admin.donors.show', compact('donor'));
    }
}
