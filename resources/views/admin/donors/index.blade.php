@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-white">Donors</h1>
            <p class="text-sm text-white/60">Review donor profiles and activity.</p>
        </div>
        <form method="get" class="flex gap-2">
            <input class="input-dark w-56" type="search" name="q" value="{{ $q }}" placeholder="Name, email, blood type">
            <button class="btn-ghost px-3 py-2 text-sm" type="submit">Search</button>
        </form>
    </div>

    <div class="glass-card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-white/10 bg-slate-950/50 text-xs uppercase tracking-wide text-white/45">
                <tr>
                    <th class="px-4 py-3">Donor</th>
                    <th class="px-4 py-3">Blood</th>
                    <th class="px-4 py-3">Donations</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @forelse ($donors as $donor)
                    <tr class="hover:bg-white/5">
                        <td class="px-4 py-3">
                            <p class="font-medium text-white">{{ $donor->name }}</p>
                            <p class="text-xs text-white/50">{{ $donor->email }}</p>
                        </td>
                        <td class="px-4 py-3 text-red-200">{{ $donor->blood_type ?? '—' }}</td>
                        <td class="px-4 py-3 text-white/70">{{ $donor->donations_count }}</td>
                        <td class="px-4 py-3 text-right">
                            <a class="text-sm text-red-300 hover:text-red-200" href="{{ route('admin.donors.show', $donor) }}">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-white/55">No donors found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $donors->links() }}</div>
@endsection
