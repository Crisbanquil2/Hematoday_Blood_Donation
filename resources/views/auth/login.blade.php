@extends('layouts.auth-donor')

@section('auth_brand')
    <div class="mb-6 text-center">
        <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-full bg-gradient-to-br from-red-500 to-red-900 text-2xl font-bold text-white shadow-xl shadow-red-900/50">H</div>
        <p class="text-xs font-semibold uppercase tracking-[0.25em] text-red-300/90">HemaToday</p>
        <p class="mt-1 text-lg font-semibold text-white">Donor sign in</p>
    </div>
@endsection

@section('content')
    @if (session('status'))
        <div class="mb-5 rounded-lg border border-emerald-500/50 bg-emerald-950/40 px-3 py-2 text-sm text-emerald-100">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-red-500/50 bg-red-950/40 px-3 py-2 text-sm text-red-100">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="post" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label class="mb-1.5 block text-xs font-medium text-white/70">Email</label>
            <input class="input-light" type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required autofocus autocomplete="username">
        </div>
        <div>
            <label class="mb-1.5 block text-xs font-medium text-white/70">Password</label>
            <input class="input-light" type="password" name="password" placeholder="Password" required autocomplete="current-password">
        </div>
        <label class="flex items-center gap-2 text-sm text-white/75">
            <input type="checkbox" name="remember" class="rounded border-slate-300 text-red-600 focus:ring-red-500/40">
            Remember me
        </label>
        <button type="submit" class="btn-auth-red">Log in</button>
    </form>

    <p class="mt-4 text-center text-sm text-white/55">
        Administrator?
        <a class="font-medium text-red-300 hover:text-red-200" href="{{ route('admin.login') }}">Admin sign in</a>
    </p>

    <div class="mt-5 flex flex-wrap items-center justify-between gap-2 text-sm">
        <a class="text-white/80 underline-offset-2 hover:text-white" href="{{ route('register') }}">Create account</a>
        <span class="text-white/35" title="Coming soon">Forgot password?</span>
    </div>
@endsection
