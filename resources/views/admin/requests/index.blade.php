@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-white">Donor requests</h1>
        <p class="text-sm text-white/60">Review schedule requests from donors (identification &amp; medical history on file).</p>
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-lg border border-emerald-500/40 bg-emerald-500/10 px-3 py-2 text-sm text-emerald-100">
            {{ session('status') }}
        </div>
    @endif

    <div class="glass-card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-white/10 bg-slate-950/50 text-xs uppercase tracking-wide text-white/45">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Donor</th>
                    <th class="px-4 py-3">Blood type</th>
                    <th class="px-4 py-3">Hospital</th>
                    <th class="px-4 py-3">Preferred date</th>
                    <th class="px-4 py-3">Screening</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @forelse ($requests as $req)
                    @php
                        $donor = $req->user;
                        $screeningOk = $donor?->identificationComplete() && $donor?->medicalScreeningComplete();
                    @endphp
                    <tr class="hover:bg-white/5">
                        <td class="px-4 py-3 text-white/55">#{{ $req->id }}</td>
                        <td class="px-4 py-3">
                            <a class="font-medium text-white hover:text-red-200" href="{{ route('admin.requests.show', $req) }}">{{ $donor?->name ?? '—' }}</a>
                            <p class="text-xs text-white/45">{{ $donor?->email }}</p>
                        </td>
                        <td class="px-4 py-3 font-semibold text-red-200">{{ $donor?->blood_type ?? '—' }}</td>
                        <td class="px-4 py-3 text-white">{{ $req->hospital?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-white/70">{{ $req->donation_date?->format('M j, Y') ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @if ($screeningOk)
                                <span class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2 py-1 text-xs text-emerald-200">Complete</span>
                            @else
                                <span class="rounded-full border border-amber-500/30 bg-amber-500/10 px-2 py-1 text-xs text-amber-200">Incomplete</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $badge = match ($req->status) {
                                    'approved' => 'border-blue-500/40 bg-blue-500/15 text-blue-100',
                                    'finding' => 'border-amber-500/40 bg-amber-500/15 text-amber-100',
                                    'rejected' => 'border-red-500/40 bg-red-500/15 text-red-100',
                                    default => 'border-white/10 text-white/75',
                                };
                            @endphp
                            <span class="rounded-full border px-2 py-1 text-xs {{ $badge }}">{{ $req->statusLabel() }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex flex-wrap items-center justify-end gap-2">
                                @if ($req->status === 'pending')
                                    <form action="{{ route('admin.requests.finding', $req) }}" method="post">
                                        @csrf
                                        <button type="submit" class="rounded-lg border border-amber-500/40 px-2 py-1 text-xs text-amber-200 hover:bg-amber-500/10">Finding</button>
                                    </form>
                                @endif
                                @if (in_array($req->status, ['pending', 'finding'], true))
                                    <form action="{{ route('admin.requests.approve', $req) }}" method="post">
                                        @csrf
                                        <button type="submit" class="rounded-lg border border-emerald-500/40 px-2 py-1 text-xs text-emerald-200 hover:bg-emerald-500/10">Approve</button>
                                    </form>
                                    <form action="{{ route('admin.requests.reject', $req) }}" method="post" onsubmit="return confirm('Reject this donor request?');">
                                        @csrf
                                        <button type="submit" class="rounded-lg border border-red-500/40 px-2 py-1 text-xs text-red-300 hover:bg-red-500/10">Reject</button>
                                    </form>
                                @endif
                                <a class="text-xs text-white/50 hover:text-red-200" href="{{ route('admin.requests.show', $req) }}">View</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-white/55">No donor requests yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $requests->links() }}</div>
@endsection
