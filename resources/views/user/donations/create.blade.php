@extends('layouts.user')

@section('content')
    <h1 class="text-2xl font-semibold text-white">Schedule a donation</h1>
    <p class="mt-1 text-sm text-white/60">Pick a hospital and preferred date. Staff will confirm availability.</p>
    <p class="mt-2 text-xs text-white/45">Signed in as <span class="text-white/75">{{ $user->name }}</span> ({{ $user->email }})</p>

    @if (session('status'))
        <div class="mt-4 rounded-lg border border-emerald-500/40 bg-emerald-500/10 px-3 py-2 text-sm text-emerald-100">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mt-4 rounded-lg border border-red-500/40 bg-red-500/10 px-3 py-2 text-sm text-red-100">
            {{ $errors->first() }}
        </div>
    @endif

    @if (! $canSchedule)
        <div class="mt-4 rounded-lg border border-amber-500/40 bg-amber-500/10 px-4 py-3 text-sm text-amber-100">
            <p class="font-medium">Complete your profile first</p>
            <p class="mt-1 text-amber-100/80">Fill out
                <a class="underline hover:text-white" href="{{ route('user.identification.edit') }}">Identification</a>
                and
                <a class="underline hover:text-white" href="{{ route('user.medical.edit') }}">Medical history</a>
                before submitting a schedule request.
            </p>
        </div>
    @endif

    <div class="mt-6 grid gap-6 lg:grid-cols-5">
        <div class="lg:col-span-3">
            @if ($hasActiveRequest)
                <div class="glass-card max-w-xl space-y-3 p-6 text-sm text-white/70">
                    <p>You already have a request under review. Staff will update your status when ready.</p>
                    <p class="text-white/50">Submit a new request after this one is approved or rejected.</p>
                </div>
            @else
                <form method="post" action="{{ route('user.donations.store') }}" class="glass-card max-w-xl space-y-4 p-6 {{ $canSchedule ? '' : 'pointer-events-none opacity-50' }}">
                    @csrf
                    <div>
                        <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-white/50">Hospital</label>
                        <select class="input-dark" name="hospital_id" required {{ $canSchedule ? '' : 'disabled' }}>
                            <option value="" disabled @selected(! old('hospital_id', $selectedHospitalId))>Select hospital</option>
                            @foreach ($hospitals as $h)
                                <option value="{{ $h->id }}" @selected((int) old('hospital_id', $selectedHospitalId) === $h->id) @disabled(! $h->is_active)>
                                    {{ $h->name }}@unless ($h->is_active) (inactive — contact admin)@endunless
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-white/50">Preferred date</label>
                        <input class="input-dark" type="date" name="donation_date" value="{{ old('donation_date') }}" required min="{{ now()->toDateString() }}" {{ $canSchedule ? '' : 'disabled' }}>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-white/50">Notes (optional)</label>
                        <textarea class="input-dark min-h-[96px]" name="notes" placeholder="Preferred time window, questions for staff...">{{ old('notes') }}</textarea>
                    </div>
                    <button class="btn-primary px-6 py-2 text-sm" type="submit" {{ $canSchedule ? '' : 'disabled' }}>Submit request</button>
                </form>
            @endif
        </div>

        <aside class="lg:col-span-2">
            <div class="glass-card sticky top-24 p-6">
                <h2 class="text-lg font-semibold text-white">Your request status</h2>
                <p class="mt-1 text-xs text-white/50">Updates after admin reviews your submission.</p>

                @if ($activeRequest)
                    @php
                        $statusStyles = match ($activeRequest->status) {
                            'approved' => 'border-blue-500/50 bg-blue-500/10 text-blue-100',
                            'finding' => 'border-amber-500/50 bg-amber-500/10 text-amber-100',
                            'rejected' => 'border-red-500/50 bg-red-500/10 text-red-100',
                            default => 'border-white/15 bg-slate-950/40 text-white/80',
                        };
                    @endphp
                    <div class="mt-4 rounded-xl border p-4 {{ $statusStyles }}">
                        <p class="text-xs uppercase tracking-wide opacity-70">Current status</p>
                        <p class="mt-1 text-xl font-semibold">{{ $activeRequest->statusLabel() }}</p>
                    </div>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-white/45">Hospital</dt>
                            <dd class="mt-0.5 text-white">{{ $activeRequest->hospital?->name ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-white/45">Preferred date</dt>
                            <dd class="mt-0.5 text-white">{{ $activeRequest->donation_date?->format('M j, Y') ?? '—' }}</dd>
                        </div>
                        @if ($activeRequest->notes)
                            <div>
                                <dt class="text-xs uppercase tracking-wide text-white/45">Your notes</dt>
                                <dd class="mt-0.5 text-white/75">{{ $activeRequest->notes }}</dd>
                            </div>
                        @endif
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-white/45">Submitted</dt>
                            <dd class="mt-0.5 text-white/70">{{ $activeRequest->created_at->format('M j, Y g:i A') }}</dd>
                        </div>
                    </dl>
                    @if ($activeRequest->status === 'approved')
                        <p class="mt-4 text-sm text-emerald-200/90">Your donation slot is approved. Please arrive on your preferred date or contact the hospital.</p>
                    @elseif ($activeRequest->status === 'finding')
                        <p class="mt-4 text-sm text-amber-200/90">Staff are finding an available slot for you. Check back here for updates.</p>
                    @elseif ($activeRequest->status === 'rejected')
                        <p class="mt-4 text-sm text-red-200/90">This request was not approved. You can submit a new request using the form.</p>
                    @else
                        <p class="mt-4 text-sm text-white/60">Pending admin review of your identification and medical history.</p>
                    @endif
                @else
                    <p class="mt-4 text-sm text-white/55">No active request. Submit the form to schedule a donation.</p>
                @endif
            </div>
        </aside>
    </div>
@endsection
