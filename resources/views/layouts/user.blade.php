@extends('layouts.base')

@section('body')
    <div class="hema-page-bg min-h-screen">
        <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(ellipse_at_20%_0%,rgba(220,38,38,0.14),transparent_45%),radial-gradient(ellipse_at_80%_100%,rgba(37,99,235,0.12),transparent_45%)]"></div>
        @include('partials.nav-user')
        <main class="relative z-10 mx-auto max-w-6xl px-4 py-10">
            @if (session('status'))
                <div class="mb-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-100">{{ session('status') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
@endsection
