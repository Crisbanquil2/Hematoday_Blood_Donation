@extends('layouts.auth-donor')

@section('auth_brand')
    <div class="mb-6 text-center">
        <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-full bg-gradient-to-br from-red-500 to-red-900 text-2xl font-bold text-white shadow-xl shadow-red-900/50">H</div>
        <p class="text-xs font-semibold uppercase tracking-[0.25em] text-red-300/90">HemaToday</p>
        <p class="mt-1 text-lg font-semibold text-white">Create donor account</p>
        <p class="mt-1 text-sm text-white/55">Join the donor community</p>
    </div>
@endsection

@section('content')
    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-red-500/50 bg-red-950/40 px-3 py-2 text-sm text-red-100">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="post" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <label class="mb-1.5 block text-xs font-medium text-white/70">Full name</label>
            <input class="input-light" type="text" name="name" value="{{ old('name') }}" placeholder="Full name" required>
        </div>
        <div>
            <label class="mb-1.5 block text-xs font-medium text-white/70">Email</label>
            <input class="input-light" type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required autocomplete="username">
        </div>
        <div>
            <label class="mb-1.5 block text-xs font-medium text-white/70">Phone (optional)</label>
            <input class="input-light" type="text" name="phone" value="{{ old('phone') }}" placeholder="Mobile number">
        </div>
        <div>
            <label class="mb-1.5 block text-xs font-medium text-white/70">Blood type</label>
            <select class="input-light" name="blood_type" required>
                <option value="" disabled @selected(! old('blood_type'))>Select blood type</option>
                @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $type)
                    <option value="{{ $type }}" @selected(old('blood_type') === $type)>{{ $type }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1.5 block text-xs font-medium text-white/70">Password</label>
            <input class="input-light" type="password" name="password" placeholder="Password" required autocomplete="new-password">
        </div>
        <div>
            <label class="mb-1.5 block text-xs font-medium text-white/70">Confirm password</label>
            <input class="input-light" type="password" name="password_confirmation" placeholder="Confirm password" required autocomplete="new-password">
        </div>
        <button type="submit" class="btn-auth-red">Register</button>
        <a href="{{ route('admin.login') }}" class="btn-auth-red">Admin login</a>
    </form>

    <p class="mt-5 text-center text-sm text-white/65">
        Already have an account?
        <a class="font-medium text-red-300 hover:text-red-200" href="{{ route('login') }}">Sign in</a>
    </p>
@endsection
