@extends('layouts.base')

@section('body')
    <div class="hema-admin-bg relative flex min-h-screen flex-col">
        <div class="pointer-events-none absolute inset-0 bg-[linear-gradient(125deg,rgba(185,28,28,0.35)_0%,rgba(15,23,42,0.2)_35%,rgba(2,6,23,0.85)_100%)]"></div>
        @include('partials.nav-auth-admin')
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
