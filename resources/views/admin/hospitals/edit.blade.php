@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-semibold text-white">Edit hospital</h1>
    <p class="mt-1 text-sm text-white/60">{{ $hospital->name }}</p>

    @if ($errors->any())
        <div class="mt-4 rounded-lg border border-red-500/40 bg-red-500/10 px-3 py-2 text-sm text-red-100">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="post" action="{{ route('admin.hospitals.update', $hospital) }}" class="glass-card mt-6 max-w-3xl p-6">
        @csrf
        @method('PUT')
        @include('admin.hospitals._form', ['hospital' => $hospital])
    </form>
@endsection
