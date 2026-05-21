@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-white">Hospitals</h1>
            <p class="text-sm text-white/60">Maintain partner facilities and availability.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <form method="get" class="flex gap-2">
                <input class="input-dark w-48" type="search" name="q" value="{{ $q }}" placeholder="Search">
                <button class="btn-ghost px-3 py-2 text-sm" type="submit">Search</button>
            </form>
            <a class="btn-primary px-4 py-2 text-sm" href="{{ route('admin.hospitals.create') }}">Create hospital</a>
        </div>
    </div>

    <div class="glass-card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-white/10 bg-slate-950/50 text-xs uppercase tracking-wide text-white/45">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Location</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @forelse ($hospitals as $hospital)
                    <tr class="hover:bg-white/5">
                        <td class="px-4 py-3 text-white/55">#{{ $hospital->id }}</td>
                        <td class="px-4 py-3 font-medium text-white">{{ $hospital->name }}</td>
                        <td class="px-4 py-3 text-white/65">{{ \Illuminate\Support\Str::limit($hospital->address ?? '—', 48) }}</td>
                        <td class="px-4 py-3">
                            @if ($hospital->is_active)
                                <span class="rounded-full bg-emerald-500/15 px-2 py-1 text-xs text-emerald-200">Active</span>
                            @else
                                <span class="rounded-full bg-red-500/15 px-2 py-1 text-xs text-red-200">Inactive</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right text-sm">
                            <a class="text-red-300 hover:text-red-200" href="{{ route('admin.hospitals.edit', $hospital) }}">Edit</a>
                            <form action="{{ route('admin.hospitals.destroy', $hospital) }}" method="post" class="inline" onsubmit="return confirm('Delete this hospital?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-3 text-white/50 hover:text-red-300">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-white/55">No hospitals yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $hospitals->links() }}</div>
@endsection
