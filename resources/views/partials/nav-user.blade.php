@php
    $is = fn (string ...$patterns): bool => request()->routeIs(...$patterns);
@endphp
<header class="hema-app-topnav w-full">
    <div class="hema-nav-bar w-full">
        <a href="{{ route('user.dashboard') }}" class="hema-nav-brand font-semibold tracking-wide text-white">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-red-500 to-red-900 text-xs font-bold shadow-md shadow-red-900/40">H</span>
            <span class="hidden text-base sm:inline">HemaToday</span>
        </a>
        <nav class="hema-nav-rail hema-nav-rail--user">
            <a class="hema-nav-link hema-nav-link--cell hema-nav-link--stacked {{ $is('user.dashboard') ? 'hema-nav-link--active' : '' }}" href="{{ route('user.dashboard') }}">
                <svg class="h-4 w-4 shrink-0 opacity-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                <span>Home</span>
            </a>
            <a class="hema-nav-link hema-nav-link--cell hema-nav-link--stacked {{ $is('user.identification.*') ? 'hema-nav-link--active' : '' }}" href="{{ route('user.identification.edit') }}">
                <svg class="h-4 w-4 shrink-0 opacity-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                <span>Identification</span>
            </a>
            <a class="hema-nav-link hema-nav-link--cell hema-nav-link--stacked {{ $is('user.medical.*') ? 'hema-nav-link--active' : '' }}" href="{{ route('user.medical.edit') }}">
                <svg class="h-4 w-4 shrink-0 opacity-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                <span>Medical history</span>
            </a>
            <a class="hema-nav-link hema-nav-link--cell hema-nav-link--stacked {{ $is('user.hospitals.*') ? 'hema-nav-link--active' : '' }}" href="{{ route('user.hospitals.index') }}">
                <svg class="h-4 w-4 shrink-0 opacity-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12h12"/><path d="M6 16h12"/><path d="M10 6h4"/></svg>
                <span>Hospital</span>
            </a>
            <a class="hema-nav-link hema-nav-link--cell hema-nav-link--stacked {{ $is('user.donations.*') ? 'hema-nav-link--active' : '' }}" href="{{ route('user.donations.create') }}">
                <svg class="h-4 w-4 shrink-0 opacity-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <span>Schedule</span>
            </a>
            <a class="hema-nav-link hema-nav-link--cell hema-nav-link--stacked {{ $is('user.profile.*') ? 'hema-nav-link--active' : '' }}" href="{{ route('user.profile.edit') }}">
                <svg class="h-4 w-4 shrink-0 opacity-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <span>Account</span>
            </a>
        </nav>
    </div>
</header>
