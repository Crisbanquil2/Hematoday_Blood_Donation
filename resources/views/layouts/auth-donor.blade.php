@extends('layouts.base')

@section('body')
    <div class="hema-page-bg relative flex min-h-screen flex-col">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(255,60,60,0.2),transparent_55%),radial-gradient(ellipse_at_bottom,rgba(30,58,138,0.35),transparent_50%)]"></div>
        @include('partials.nav-auth-donor')
        <div class="relative z-10 flex flex-1 flex-col items-center justify-center px-4 py-10">
            <div class="w-full max-w-md">
                <div class="glass-panel-auth p-8 sm:p-10">
                    @hasSection('auth_brand')
                        @yield('auth_brand')
                    @endif
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
@endsection
