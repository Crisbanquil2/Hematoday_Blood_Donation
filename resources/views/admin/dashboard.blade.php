@extends('layouts.admin')

@section('content')
    <div class="mb-8 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-white sm:text-3xl">Dashboard</h1>
            <p class="text-sm text-white/60">Overview of donors, hospitals, and blood movement.</p>
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="glass-card border-t-2 border-red-500/70 p-5">
            <p class="text-xs uppercase tracking-wide text-white/50">Total donors</p>
            <p class="mt-2 text-3xl font-semibold text-white">{{ number_format($stats['donors']) }}</p>
        </div>
        <div class="glass-card border-t-2 border-blue-500/70 p-5">
            <p class="text-xs uppercase tracking-wide text-white/50">Hospitals</p>
            <p class="mt-2 text-3xl font-semibold text-white">{{ number_format($stats['hospitals']) }}</p>
        </div>
        <div class="glass-card border-t-2 border-amber-500/70 p-5">
            <p class="text-xs uppercase tracking-wide text-white/50">Pending donor requests</p>
            <p class="mt-2 text-3xl font-semibold text-white">{{ number_format($stats['requests_open']) }}</p>
        </div>
        <div class="glass-card border-t-2 border-emerald-500/70 p-5">
            <p class="text-xs uppercase tracking-wide text-white/50">Completed donations ({{ now()->year }})</p>
            <p class="mt-2 text-3xl font-semibold text-white">{{ number_format($stats['donations_year']) }}</p>
        </div>
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-3">
        <div class="glass-card p-6 xl:col-span-2">
            <div class="mb-4 flex items-center justify-between gap-2">
                <h2 class="text-lg font-semibold text-white">Donations by month</h2>
                <span class="text-xs text-white/45">{{ now()->year }}</span>
            </div>
            <canvas id="donationsChart" height="120"></canvas>
        </div>
        <div class="glass-card p-6">
            <h2 class="text-lg font-semibold text-white">Latest donor requests</h2>
            <ul class="mt-4 space-y-3 text-sm">
                @forelse ($recentRequests as $req)
                    <li class="rounded-lg border border-white/10 bg-slate-950/40 p-3">
                        <p class="font-medium text-white">{{ $req->user?->name }}</p>
                        <p class="text-xs text-white/55">{{ $req->hospital?->name }} · {{ $req->statusLabel() }}</p>
                    </li>
                @empty
                    <li class="text-white/55">No donor requests yet.</li>
                @endforelse
            </ul>
            <a class="btn-ghost mt-4 block w-full text-center text-sm" href="{{ route('admin.requests.index') }}">Manage requests</a>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const ctx = document.getElementById('donationsChart');
        if (ctx) {
            const data = @json($chartMonths);
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
                    datasets: [{
                        label: 'Completed donations',
                        data: data,
                        backgroundColor: 'rgba(248,113,113,0.55)',
                        borderColor: 'rgba(248,113,113,0.95)',
                        borderWidth: 1,
                        borderRadius: 6,
                    }],
                },
                options: {
                    responsive: true,
                    plugins: { legend: { labels: { color: '#e2e8f0' } } },
                    scales: {
                        x: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(148,163,184,0.12)' } },
                        y: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(148,163,184,0.12)' }, beginAtZero: true, precision: 0 },
                    },
                },
            });
        }
    </script>
@endpush
