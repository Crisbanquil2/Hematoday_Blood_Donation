@extends('layouts.admin')

@section('content')
    <a href="{{ route('admin.requests.index') }}" class="text-sm text-red-300 hover:text-red-200">← Back to requests</a>

    @php $donor = $request->user; @endphp

    <div class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-white">Request #{{ $request->id }}</h1>
            <p class="mt-1 text-sm text-white/60">{{ $donor?->name }} · {{ $request->statusLabel() }}</p>
        </div>
        @if (in_array($request->status, ['pending', 'finding'], true))
            <div class="flex flex-wrap gap-2">
                @if ($request->status === 'pending')
                    <form action="{{ route('admin.requests.finding', $request) }}" method="post">
                        @csrf
                        <button type="submit" class="btn-ghost border border-amber-500/40 px-4 py-2 text-sm text-amber-200">Mark finding slot</button>
                    </form>
                @endif
                <form action="{{ route('admin.requests.approve', $request) }}" method="post">
                    @csrf
                    <button type="submit" class="btn-primary px-4 py-2 text-sm">Approve</button>
                </form>
                <form action="{{ route('admin.requests.reject', $request) }}" method="post" onsubmit="return confirm('Reject this request?');">
                    @csrf
                    <button type="submit" class="rounded-lg border border-red-500/50 px-4 py-2 text-sm text-red-200 hover:bg-red-500/10">Reject</button>
                </form>
            </div>
        @endif
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <div class="glass-card p-6 lg:col-span-2">
            <h2 class="text-lg font-semibold text-white">Schedule details</h2>
            <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs uppercase tracking-wide text-white/45">Hospital</dt>
                    <dd class="mt-1 text-white">{{ $request->hospital?->name ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-white/45">Preferred date</dt>
                    <dd class="mt-1 text-white">{{ $request->donation_date?->format('l, M j, Y') ?? '—' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs uppercase tracking-wide text-white/45">Notes</dt>
                    <dd class="mt-1 text-white/80">{{ $request->notes ?: '—' }}</dd>
                </div>
            </dl>
        </div>
        <div class="glass-card p-6">
            <h2 class="text-lg font-semibold text-white">Donor</h2>
            <p class="mt-2 text-sm text-white/70">{{ $donor?->email }}</p>
            <p class="mt-1 text-sm text-white">Blood type: <span class="font-semibold text-red-200">{{ $donor?->blood_type ?? '—' }}</span></p>
            <a class="mt-4 inline-block text-sm text-red-300 hover:text-red-200" href="{{ route('admin.donors.show', $donor) }}">Full donor profile →</a>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="glass-card p-6">
            <h2 class="text-lg font-semibold text-white">Identification</h2>
            @if ($donor?->identificationComplete())
                <dl class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between gap-2 border-b border-white/5 pb-2">
                        <span class="text-white/50">ID type</span>
                        <span class="text-white">{{ $donor->id_type }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-white/50">ID number</span>
                        <span class="text-white">{{ $donor->id_number }}</span>
                    </div>
                </dl>
            @else
                <p class="mt-3 text-sm text-amber-200/90">Not completed.</p>
            @endif
        </div>
        <div class="glass-card p-6">
            <h2 class="text-lg font-semibold text-white">Medical history</h2>
            @if (empty($donor?->medical_history))
                <p class="mt-3 text-sm text-amber-200/90">Not submitted.</p>
            @else
                <ul class="mt-4 space-y-2 text-sm text-white/75">
                    @foreach ($donor->medical_history as $key => $val)
                        <li class="flex justify-between gap-2 border-b border-white/5 pb-2">
                            <span class="text-white/50">{{ str_replace('_', ' ', $key) }}</span>
                            <span class="font-medium text-white">{{ $val }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection
