<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hospital;
use App\Support\Activity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HospitalManageController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();

        $hospitals = Hospital::query()
            ->when($q, fn ($query) => $query->where('name', 'like', '%'.$q.'%'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.hospitals.index', compact('hospitals', 'q'));
    }

    public function create(): View
    {
        return view('admin.hospitals.create', ['hospital' => new Hospital]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $hospital = Hospital::query()->create($data);

        Activity::record('hospital.created', $hospital);

        return redirect()->route('admin.hospitals.index')->with('status', 'Hospital created.');
    }

    public function edit(Hospital $hospital): View
    {
        return view('admin.hospitals.edit', compact('hospital'));
    }

    public function update(Request $request, Hospital $hospital): RedirectResponse
    {
        $hospital->update($this->validated($request));

        Activity::record('hospital.updated', $hospital);

        return redirect()->route('admin.hospitals.index')->with('status', 'Hospital updated.');
    }

    public function destroy(Hospital $hospital): RedirectResponse
    {
        $id = $hospital->id;
        $hospital->delete();

        Activity::record('hospital.deleted', meta: ['hospital_id' => $id]);

        return redirect()->route('admin.hospitals.index')->with('status', 'Hospital removed.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:32'],
            'email' => ['nullable', 'email', 'max:255'],
            'operating_hours' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['required', 'in:0,1'],
        ]);
        $data['is_active'] = (bool) (int) $data['is_active'];

        return $data;
    }
}
