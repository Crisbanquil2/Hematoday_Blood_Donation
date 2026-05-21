@extends('layouts.user')

@section('content')
    <a href="{{ route('user.hospitals.index') }}" class="text-sm text-red-300 hover:text-red-200">← Back to hospitals</a>
    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="glass-card p-6 lg:col-span-2">
            <h1 class="text-2xl font-semibold text-white">{{ $hospital->name }}</h1>
            <p class="mt-2 text-sm text-white/65">{{ $hospital->address ?? 'Address on file with coordinator.' }}</p>
            <dl class="mt-6 grid gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs uppercase tracking-wide text-white/45">Phone</dt>
                    <dd class="mt-1 text-white">{{ $hospital->phone ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-white/45">Email</dt>
                    <dd class="mt-1 text-white">{{ $hospital->email ?? '—' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs uppercase tracking-wide text-white/45">Hours</dt>
                    <dd class="mt-1 text-white/80">{{ $hospital->operating_hours ?? 'Contact hospital for hours.' }}</dd>
                </div>
            </dl>
            <a href="{{ route('user.donations.create', ['hospital_id' => $hospital->id]) }}" class="btn-primary mt-8 inline-flex px-6 py-2 text-sm">Schedule here</a>
        </div>
        <div class="glass-card p-6">
            <h2 class="text-lg font-semibold text-white">Your donation request</h2>
            <p class="mt-3 text-sm text-white/60">To check <strong class="text-white">your</strong> approval status (pending, finding, approved), go to the Schedule page. Hospital blood needs listed here are separate from your personal schedule.</p>
            <a class="btn-ghost mt-4 inline-flex px-4 py-2 text-sm" href="{{ route('user.donations.create') }}">Open Schedule</a>
        </div>
    </div>
@endsection
