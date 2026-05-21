@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-semibold text-white">Account</h1>
    <p class="mt-1 text-sm text-white/60">Signed-in administrator</p>

    <div class="glass-card mt-8 max-w-lg p-6">
        <dl class="space-y-4 text-sm">
            <div>
                <dt class="text-xs uppercase tracking-wide text-white/45">Name</dt>
                <dd class="mt-1 text-lg font-medium text-white">{{ auth('admin')->user()->name }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase tracking-wide text-white/45">Email</dt>
                <dd class="mt-1 text-white">{{ auth('admin')->user()->email }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase tracking-wide text-white/45">Role</dt>
                <dd class="mt-1 text-white/80">Administrator</dd>
            </div>
        </dl>
        <div class="mt-8 flex flex-wrap gap-3">
            <a class="btn-ghost text-sm" href="{{ route('admin.dashboard') }}">Back to dashboard</a>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <input type="hidden" name="portal" value="admin">
                <button type="submit" class="btn-primary px-5 py-2 text-sm">Sign out</button>
            </form>
        </div>
    </div>
@endsection
