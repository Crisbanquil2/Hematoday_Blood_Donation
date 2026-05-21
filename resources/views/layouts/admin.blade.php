@extends('layouts.base')

@section('body')
    <div class="hema-admin-bg min-h-screen text-slate-100">
        <div class="pointer-events-none fixed inset-0 bg-[linear-gradient(125deg,rgba(185,28,28,0.35)_0%,rgba(15,23,42,0.2)_35%,rgba(2,6,23,0.85)_100%)]"></div>
        <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(circle_at_20%_20%,rgba(248,113,113,0.1),transparent_40%),radial-gradient(circle_at_90%_10%,rgba(59,130,246,0.1),transparent_35%)]"></div>
        <div class="relative z-10 flex min-h-screen flex-col">
            @include('partials.nav-admin')
            <main class="flex-1 px-4 py-6 sm:px-8 sm:py-8">
                @if (session('status'))
                    <div class="mb-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-100">{{ session('status') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
@endsection
