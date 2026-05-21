<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Hospital;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HospitalController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();

        $hospitals = Hospital::query()
            ->where('is_active', true)
            ->when($q, fn ($query) => $query->where(function ($inner) use ($q) {
                $inner->where('name', 'like', '%'.$q.'%')
                    ->orWhere('address', 'like', '%'.$q.'%');
            }))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('user.hospitals.index', compact('hospitals', 'q'));
    }

    public function show(Hospital $hospital): View
    {
        abort_unless($hospital->is_active, 404);

        return view('user.hospitals.show', compact('hospital'));
    }
}
