@extends('layouts.base')

@section('body')
    <div class="hema-page-bg relative flex min-h-screen flex-col overflow-hidden">
        @include('partials.nav-guest')
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(248,113,113,0.2),transparent_45%),radial-gradient(circle_at_70%_80%,rgba(59,130,246,0.15),transparent_40%)]"></div>
        <div class="relative z-10 mx-auto flex min-h-0 flex-1 max-w-6xl flex-col justify-center px-4 py-12 lg:flex-row lg:items-center lg:gap-16">
            @if (session('status'))
                <div class="absolute left-4 right-4 top-24 z-20 mx-auto max-w-lg rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-center text-sm text-emerald-100">
                    {{ session('status') }}
                </div>
            @endif
            <div class="mb-12 flex-1 lg:mb-0">
                <div class="mb-6 inline-flex items-center gap-3 rounded-full border border-white/15 bg-white/5 px-4 py-2 text-sm text-white/80 backdrop-blur-md">
                    <span class="h-2 w-2 rounded-full bg-red-500 shadow-[0_0_12px_rgba(239,68,68,0.9)]"></span>
                    Connecting donors and hospitals
                </div>
                <h1 class="text-4xl font-semibold leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Give blood.
                    <span class="bg-gradient-to-r from-red-400 to-rose-200 bg-clip-text text-transparent">Save lives.</span>
                </h1>
                <div class="mt-10 flex flex-wrap gap-4">
                    @if (\App\Support\AuthGuards::donorLoggedIn())
                        <a class="btn-primary px-8 py-3" href="{{ route('user.dashboard') }}">Donor dashboard</a>
                    @endif
                    @if (\App\Support\AuthGuards::adminLoggedIn())
                        <a class="btn-ghost px-8 py-3" href="{{ route('admin.dashboard') }}">Admin dashboard</a>
                    @endif
                    @if (! \App\Support\AuthGuards::donorLoggedIn() && ! \App\Support\AuthGuards::adminLoggedIn())
                        <a class="btn-primary px-8 py-3" href="{{ route('register') }}">Create donor account</a>
                        <a class="btn-ghost px-8 py-3" href="{{ route('login') }}">Donor sign in</a>
                        <a class="btn-ghost px-6 py-3 text-sm" href="{{ route('admin.login') }}">Admin portal</a>
                    @endif
                </div>
            </div>
            <div class="flex-1">
                <div class="glass-panel p-8 sm:p-10">
                    <h2 class="text-lg font-semibold text-white">Why HemaToday?</h2>
                    <ul class="mt-6 space-y-4 text-sm text-white/75">
                        <li class="flex gap-3">
                            <span class="mt-0.5 h-6 w-6 shrink-0 rounded-full bg-red-500/20 text-center text-xs leading-6 text-red-300">1</span>
                            <span>Guided identification and medical history capture for safer screening.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="mt-0.5 h-6 w-6 shrink-0 rounded-full bg-blue-500/20 text-center text-xs leading-6 text-blue-300">2</span>
                            <span>Hospital directory with active status and blood request visibility.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="mt-0.5 h-6 w-6 shrink-0 rounded-full bg-emerald-500/20 text-center text-xs leading-6 text-emerald-300">3</span>
                            <span>Admin tools for hospitals, urgent requests, donors, and audit logs.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
