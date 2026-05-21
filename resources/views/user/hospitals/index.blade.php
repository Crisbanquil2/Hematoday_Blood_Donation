@extends('layouts.user')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-white">Hospitals</h1>
            <p class="text-sm text-white/60">Search partner facilities and view open needs.</p>
        </div>
        <form method="get" class="flex w-full max-w-md gap-2">
            <input class="input-dark" type="search" name="q" value="{{ $q }}" placeholder="Search name or address">
            <button class="btn-primary px-4 py-2 text-sm" type="submit">Search</button>
        </form>
    </div>

    <div class="glass-card overflow-hidden">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-white/10 bg-slate-950/50 text-xs uppercase tracking-wide text-white/45">
                <tr>
                    <th class="px-4 py-3">Hospital</th>
                    <th class="px-4 py-3">Location</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @forelse ($hospitals as $hospital)
                    <tr class="hover:bg-white/5">
                        <td class="px-4 py-3 font-medium text-white">{{ $hospital->name }}</td>
                        <td class="px-4 py-3 text-white/65">{{ $hospital->address ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @if ($hospital->is_active)
                                <span class="rounded-full bg-emerald-500/15 px-2 py-1 text-xs text-emerald-200">Active</span>
                            @else
                                <span class="rounded-full bg-red-500/15 px-2 py-1 text-xs text-red-200">Inactive</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a class="text-sm font-medium text-red-300 hover:text-red-200" href="{{ route('user.hospitals.show', $hospital) }}">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-white/55">No hospitals found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $hospitals->links() }}</div>
@endsection
