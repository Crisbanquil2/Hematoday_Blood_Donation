@extends('layouts.user')

@section('content')
    <div class="mb-8 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-white sm:text-3xl">Hello, {{ $user->name }}</h1>
            <p class="text-sm text-white/65">Track your journey as a donor and explore partner hospitals.</p>
        </div>
        <a href="{{ route('user.donations.create') }}" class="btn-primary shrink-0 px-5 py-2 text-sm">Schedule donation</a>
    </div>

    <div class="mb-8 grid gap-4 sm:grid-cols-3">
        <div class="glass-card border-t-2 border-red-500/70 p-5">
            <p class="text-xs uppercase tracking-wide text-white/50">Your donations</p>
            <p class="mt-2 text-3xl font-semibold text-white">{{ number_format($stats['donations_total']) }}</p>
        </div>
        <div class="glass-card border-t-2 border-blue-500/70 p-5">
            <p class="text-xs uppercase tracking-wide text-white/50">Completed</p>
            <p class="mt-2 text-3xl font-semibold text-white">{{ number_format($stats['donations_completed']) }}</p>
        </div>
        <div class="glass-card border-t-2 border-amber-500/70 p-5">
            <p class="text-xs uppercase tracking-wide text-white/50">Schedule request</p>
            <p class="mt-2 text-lg font-semibold text-white">{{ $stats['active_request'] ? 'Under review' : 'None active' }}</p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="glass-card p-6 lg:col-span-2">
            <div class="mb-4 flex items-center justify-between gap-2">
                <h2 class="text-lg font-semibold text-white">Your onboarding</h2>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <a href="{{ route('user.identification.edit') }}" class="rounded-xl border border-white/10 bg-slate-950/40 p-4 hover:border-red-400/40">
                    <p class="text-sm font-medium text-white">Identification</p>
                    <p class="mt-1 text-xs text-white/55">{{ $user->identificationComplete() ? 'Completed' : 'Action needed' }}</p>
                </a>
                <a href="{{ route('user.medical.edit') }}" class="rounded-xl border border-white/10 bg-slate-950/40 p-4 hover:border-red-400/40">
                    <p class="text-sm font-medium text-white">Medical history</p>
                    <p class="mt-1 text-xs text-white/55">{{ $user->medicalScreeningComplete() ? 'Submitted' : 'Action needed' }}</p>
                </a>
            </div>
        </div>
        <div class="glass-card p-6">
            <h2 class="text-lg font-semibold text-white">Your profile</h2>
            <dl class="mt-4 space-y-2 text-sm text-white/75">
                <div class="flex justify-between gap-2"><dt class="text-white/45">Blood</dt><dd class="font-medium text-white">{{ $user->blood_type ?? '—' }}</dd></div>
                <div class="flex justify-between gap-2"><dt class="text-white/45">Phone</dt><dd class="font-medium text-white">{{ $user->phone ?? '—' }}</dd></div>
                <div class="flex justify-between gap-2"><dt class="text-white/45">Email</dt><dd class="truncate font-medium text-white">{{ $user->email }}</dd></div>
            </dl>
            <a class="btn-ghost mt-5 w-full text-center text-sm" href="{{ route('user.profile.edit') }}">Edit account</a>
        </div>
    </div>

    <div class="glass-card mt-8 p-6">
        <h2 class="text-lg font-semibold text-white">Recent donation activity</h2>
        @if ($myDonations->isEmpty())
            <p class="mt-4 text-sm text-white/55">No donations yet. Schedule your first visit from a partner hospital.</p>
        @else
            <ul class="mt-4 divide-y divide-white/10 text-sm">
                @foreach ($myDonations as $d)
                    <li class="flex flex-wrap items-center justify-between gap-2 py-3">
                        <div>
                            <p class="font-medium text-white">{{ $d->hospital?->name ?? 'Any site' }}</p>
                            <p class="text-xs text-white/50">{{ $d->donation_date?->format('M j, Y') ?? 'TBD' }} · {{ $d->status }}</p>
                        </div>
                        <span class="rounded-full border border-white/15 px-3 py-1 text-xs text-white/70">{{ $d->volume_ml }} ml</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
