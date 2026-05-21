@extends('layouts.user')

@section('content')
    <h1 class="text-2xl font-semibold text-white">Identification</h1>
    <p class="mt-1 text-sm text-white/60">Government ID used for donor verification.</p>

    @if ($errors->any())
        <div class="mt-4 rounded-lg border border-red-500/40 bg-red-500/10 px-3 py-2 text-sm text-red-100">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="post" action="{{ route('user.identification.update') }}" class="glass-card mt-6 max-w-xl space-y-4 p-6">
        @csrf
        @method('PUT')
        <div>
            <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-white/50">ID type</label>
            <select class="input-dark" name="id_type" required>
                <option value="" disabled @selected(! old('id_type', $user->id_type))>Select</option>
                @foreach (['National ID', 'Passport', 'Driver license', 'Other'] as $type)
                    <option value="{{ $type }}" @selected(old('id_type', $user->id_type) === $type)>{{ $type }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-white/50">ID number</label>
            <input class="input-dark" type="text" name="id_number" value="{{ old('id_number', $user->id_number) }}" required>
        </div>
        <button class="btn-primary px-6 py-2 text-sm" type="submit">Save identification</button>
    </form>
@endsection
