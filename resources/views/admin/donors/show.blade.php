@extends('layouts.admin')

@section('content')
    <a href="{{ route('admin.donors.index') }}" class="text-sm text-red-300 hover:text-red-200">← Back to donors</a>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="glass-card p-6 lg:col-span-2">
            <h1 class="text-2xl font-semibold text-white">{{ $donor->name }}</h1>
            <p class="mt-1 text-sm text-white/60">{{ $donor->email }}</p>
            <dl class="mt-6 grid gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs uppercase tracking-wide text-white/45">Blood type</dt>
                    <dd class="mt-1 text-white">{{ $donor->blood_type ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-white/45">Phone</dt>
                    <dd class="mt-1 text-white">{{ $donor->phone ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-white/45">ID</dt>
                    <dd class="mt-1 text-white">{{ $donor->id_type ?? '—' }} {{ $donor->id_number ? '· '.$donor->id_number : '' }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-white/45">Gender / Birth</dt>
                    <dd class="mt-1 text-white">{{ $donor->gender ?? '—' }} · {{ $donor->birth_date?->format('M j, Y') ?? '—' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs uppercase tracking-wide text-white/45">Address</dt>
                    <dd class="mt-1 text-white/80">{{ $donor->address ?? '—' }}</dd>
                </div>
            </dl>
        </div>
        <div class="glass-card p-6">
            <h2 class="text-lg font-semibold text-white">Medical screening</h2>
            @if (empty($donor->medical_history))
                <p class="mt-3 text-sm text-white/55">Not submitted.</p>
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

    <div class="glass-card mt-8 p-6">
        <h2 class="text-lg font-semibold text-white">Donation history</h2>
        @if ($donor->donations->isEmpty())
            <p class="mt-3 text-sm text-white/55">No donations recorded.</p>
        @else
            <table class="mt-4 min-w-full text-left text-sm">
                <thead class="text-xs uppercase tracking-wide text-white/45">
                    <tr>
                        <th class="py-2">Date</th>
                        <th class="py-2">Hospital</th>
                        <th class="py-2">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @foreach ($donor->donations as $d)
                        <tr>
                            <td class="py-2 text-white/80">{{ $d->donation_date?->format('M j, Y') ?? '—' }}</td>
                            <td class="py-2 text-white">{{ $d->hospital?->name ?? '—' }}</td>
                            <td class="py-2 text-white/70">{{ $d->status }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
