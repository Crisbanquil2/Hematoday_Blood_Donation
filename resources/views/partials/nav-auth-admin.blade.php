@php
    $is = fn (string ...$patterns): bool => request()->routeIs(...$patterns);
    $adminIn = \App\Support\AuthGuards::adminLoggedIn();
    $donorIn = \App\Support\AuthGuards::donorLoggedIn();
@endphp
<header class="hema-app-topnav w-full">
    <div class="hema-nav-bar w-full">
        <a href="{{ $adminIn ? route('admin.dashboard') : route('home') }}" class="hema-nav-brand font-semibold tracking-wide text-white">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-red-500 to-red-900 text-xs font-bold shadow-md shadow-red-900/40">H</span>
            <span class="text-base">HemaToday</span>
        </a>
        <nav class="hema-nav-rail hema-nav-rail--admin hema-nav-rail--auth">
            <a class="hema-nav-link hema-nav-link--cell {{ $is('home') ? 'hema-nav-link--active' : '' }}" href="{{ route('home') }}"><span>Home</span></a>
            @if ($adminIn)
                <a class="hema-nav-link hema-nav-link--cell {{ $is('admin.*') ? 'hema-nav-link--active' : '' }}" href="{{ route('admin.dashboard') }}"><span>Dashboard</span></a>
            @else
                <a class="hema-nav-link hema-nav-link--cell {{ $is('admin.login') ? 'hema-nav-link--active' : '' }}" href="{{ route('admin.login') }}"><span>Admin login</span></a>
                <a class="hema-nav-link hema-nav-link--cell {{ $is('admin.register') ? 'hema-nav-link--active' : '' }}" href="{{ route('admin.register') }}"><span>Admin sign up</span></a>
            @endif
            @if ($donorIn)
                <a class="hema-nav-link hema-nav-link--cell" href="{{ route('user.dashboard') }}"><span>Donor portal</span></a>
            @else
                <a class="hema-nav-link hema-nav-link--cell {{ $is('login') ? 'hema-nav-link--active' : '' }}" href="{{ route('login') }}"><span>Donor login</span></a>
                <a class="hema-nav-link hema-nav-link--cell {{ $is('register') ? 'hema-nav-link--active' : '' }}" href="{{ route('register') }}"><span>Register</span></a>
            @endif
        </nav>
    </div>
</header>
