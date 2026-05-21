@php
    $is = fn (string ...$patterns): bool => request()->routeIs(...$patterns);
@endphp
<header class="hema-app-topnav w-full">
    <div class="hema-nav-bar w-full">
        <a href="{{ route('admin.dashboard') }}" class="hema-nav-brand font-semibold tracking-wide text-white">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-red-500 to-red-900 text-xs font-bold shadow-md shadow-red-900/40">H</span>
            <span class="hidden text-base sm:inline">HemaToday</span>
        </a>
        <nav class="hema-nav-rail hema-nav-rail--admin">
            <a class="hema-nav-link hema-nav-link--cell {{ $is('admin.dashboard') ? 'hema-nav-link--active' : '' }}" href="{{ route('admin.dashboard') }}">
                <svg class="h-4 w-4 shrink-0 opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                <span>Dashboard</span>
            </a>
            <a class="hema-nav-link hema-nav-link--cell {{ $is('admin.hospitals.*') ? 'hema-nav-link--active' : '' }}" href="{{ route('admin.hospitals.index') }}">
                <svg class="h-4 w-4 shrink-0 opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12h12"/><path d="M6 16h12"/><path d="M10 6h4"/></svg>
                <span>Hospital</span>
            </a>
            <a class="hema-nav-link hema-nav-link--cell {{ $is('admin.requests.*') ? 'hema-nav-link--active' : '' }}" href="{{ route('admin.requests.index') }}">
                <svg class="h-4 w-4 shrink-0 opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                <span>Request</span>
            </a>
            <a class="hema-nav-link hema-nav-link--cell {{ $is('admin.donors.*') ? 'hema-nav-link--active' : '' }}" href="{{ route('admin.donors.index') }}">
                <svg class="h-4 w-4 shrink-0 opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <span>Users</span>
            </a>
            <a class="hema-nav-link hema-nav-link--cell {{ $is('admin.logs') ? 'hema-nav-link--active' : '' }}" href="{{ route('admin.logs') }}">
                <svg class="h-4 w-4 shrink-0 opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                <span>Logs</span>
            </a>
            <a class="hema-nav-link hema-nav-link--cell {{ $is('admin.account') ? 'hema-nav-link--active' : '' }}" href="{{ route('admin.account') }}">
                <svg class="h-4 w-4 shrink-0 opacity-85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <span>Account</span>
            </a>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <input type="hidden" name="portal" value="admin">
                <button type="submit" class="hema-nav-link hema-nav-link--cell hema-nav-link--logout font-semibold"><span>Logout</span></button>
            </form>
        </nav>
    </div>
</header>
