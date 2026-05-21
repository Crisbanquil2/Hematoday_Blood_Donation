@extends('layouts.user')

@section('content')
    <h1 class="text-2xl font-semibold text-white">Medical screening</h1>
    <p class="mt-1 text-sm text-white/60">Answer honestly; clinic staff may follow up.</p>

    @if ($errors->any())
        <div class="mt-4 rounded-lg border border-red-500/40 bg-red-500/10 px-3 py-2 text-sm text-red-100">
            Please answer all items.
        </div>
    @endif

    @php
        $labels = [
            'fever_recent' => 'Fever, infection, or flu-like symptoms in the last 2 weeks?',
            'medications' => 'Taking antibiotics or blood-thinning medication recently?',
            'tattoo_recent' => 'Tattoo or piercing in the last 12 months?',
            'pregnancy' => 'Currently pregnant or breastfeeding?',
            'chronic_illness' => 'History of chronic illness affecting blood safety (heart, liver, cancer)?',
        ];
        $old = old() ?: ($user->medical_history ?? []);
    @endphp

    <form method="post" action="{{ route('user.medical.update') }}" class="glass-card mt-6 max-w-2xl space-y-5 p-6">
        @csrf
        @method('PUT')
        @foreach (\App\Http\Controllers\User\MedicalHistoryController::QUESTION_KEYS as $key)
            <div class="rounded-xl border border-white/10 bg-slate-950/40 p-4">
                <p class="text-sm font-medium text-white">{{ $labels[$key] }}</p>
                <div class="mt-3 flex gap-4 text-sm text-white/80">
                    <label class="flex items-center gap-2">
                        <input type="radio" name="{{ $key }}" value="yes" class="accent-red-500" @checked(($old[$key] ?? '') === 'yes') required>
                        Yes
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="radio" name="{{ $key }}" value="no" class="accent-red-500" @checked(($old[$key] ?? '') === 'no')>
                        No
                    </label>
                </div>
            </div>
        @endforeach
        <button class="btn-primary px-6 py-2 text-sm" type="submit">Submit screening</button>
    </form>
@endsection
