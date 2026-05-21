@php
    $is = fn (string ...$patterns): bool => request()->routeIs(...$patterns);
@endphp
<header class="hema-app-topnav w-full">
    <div class="hema-nav-bar w-full">
        <a href="{{ route('home') }}" class="hema-nav-brand font-semibold tracking-wide text-white">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-red-500 to-red-900 text-xs font-bold shadow-md shadow-red-900/40">H</span>
            <span class="text-base">HemaToday</span>
        </a>
        <nav class="hema-nav-rail">
            <a class="hema-nav-link hema-nav-link--cell {{ $is('home') ? 'hema-nav-link--active' : '' }}" href="{{ route('home') }}"><span>Home</span></a>
            @if (\App\Support\AuthGuards::donorLoggedIn())
                <a class="hema-nav-link hema-nav-link--cell {{ $is('user.*') ? 'hema-nav-link--active' : '' }}" href="{{ route('user.dashboard') }}"><span>Donor</span></a>
            @endif
            @if (\App\Support\AuthGuards::adminLoggedIn())
                <a class="hema-nav-link hema-nav-link--cell {{ $is('admin.*') ? 'hema-nav-link--active' : '' }}" href="{{ route('admin.dashboard') }}"><span>Admin</span></a>
            @endif
            @if (! \App\Support\AuthGuards::donorLoggedIn() && ! \App\Support\AuthGuards::adminLoggedIn())
                <a class="hema-nav-link hema-nav-link--cell {{ $is('login') ? 'hema-nav-link--active' : '' }}" href="{{ route('login') }}"><span>Donor login</span></a>
                <a class="hema-nav-link hema-nav-link--cell {{ $is('register') ? 'hema-nav-link--active' : '' }}" href="{{ route('register') }}"><span>Register</span></a>
                <a class="hema-nav-link hema-nav-link--cell {{ $is('admin.login', 'admin.register') ? 'hema-nav-link--active' : '' }}" href="{{ route('admin.login') }}"><span>Admin login</span></a>
            @endif
            @if (\App\Support\AuthGuards::donorLoggedIn() || \App\Support\AuthGuards::adminLoggedIn())
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <input type="hidden" name="portal" value="all">
                    <button type="submit" class="hema-nav-link hema-nav-link--cell hema-nav-link--logout font-semibold"><span>Logout all</span></button>
                </form>
            @endif
        </nav>
    </div>
</header>
