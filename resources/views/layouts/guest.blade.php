@extends('layouts.base')

@section('body')
    <div class="hema-page-bg relative flex min-h-screen flex-col">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(255,60,60,0.2),transparent_55%),radial-gradient(ellipse_at_bottom,rgba(30,58,138,0.35),transparent_50%)]"></div>
        <div class="pointer-events-none absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22%3E%3Cfilter id=%22n%22%3E%3CfeTurbulence type=%22fractalNoise%22 baseFrequency=%220.8%22 numOctaves=%224%22 stitchTiles=%22stitch%22/%3E%3C/filter%3E%3Crect width=%22100%25%22 height=%22100%25%22 filter=%22url(%23n)%22 opacity=%220.04%22/%3E%3C/svg%3E')] opacity-40"></div>

        @include('partials.nav-guest')

        <div class="relative z-10 flex flex-1 flex-col items-center justify-center px-4 py-10">
            <div class="w-full max-w-md">
                <div class="glass-panel-auth p-8 sm:p-10">
                    @hasSection('auth_brand')
                        @yield('auth_brand')
                    @endif
                    @yield('content')
                </div>
                @hasSection('below_card')
                    <div class="mt-4">
                        @yield('below_card')
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
