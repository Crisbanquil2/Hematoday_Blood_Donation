@extends('layouts.user')

@section('content')
    <div class="mx-auto flex w-full max-w-md flex-col items-center px-2 text-center sm:max-w-lg">
        <h1 class="text-2xl font-semibold text-white sm:text-3xl">Account</h1>
        <p class="mt-1 max-w-sm text-sm text-white/60">Manage your photo and contact details.</p>
        <p class="mt-2 text-xs text-white/45">Signed in as <span class="text-white/75">{{ $user->email }}</span></p>

        @if (session('status'))
            <div class="mt-4 w-full rounded-lg border border-emerald-500/40 bg-emerald-500/10 px-3 py-2 text-sm text-emerald-100">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-4 w-full rounded-lg border border-red-500/40 bg-red-500/10 px-3 py-2 text-left text-sm text-red-100">
                {{ $errors->first() }}
            </div>
        @endif

        <form id="profile-form" method="post" action="{{ route('user.profile.update') }}" enctype="multipart/form-data" class="glass-card mt-6 w-full space-y-4 p-5 text-left sm:p-6">
            @csrf
            <div class="flex flex-col items-center gap-4 border-b border-white/10 pb-5">
                <div class="flex shrink-0 flex-col items-center gap-2">
                    <div id="avatar-preview" class="relative h-28 w-28">
                        @if ($user->avatarPublicUrl())
                            <img id="avatar-img" src="{{ $user->avatarPublicUrl() }}" alt="" class="h-28 w-28 rounded-full border-2 border-white/15 object-cover shadow-lg">
                            <div id="avatar-initials" class="hidden h-28 w-28 items-center justify-center rounded-full border-2 border-white/15 bg-gradient-to-br from-red-900/60 to-slate-900 text-3xl font-bold text-white/90 shadow-lg">
                                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) }}
                            </div>
                        @else
                            <img id="avatar-img" src="" alt="" class="hidden h-28 w-28 rounded-full border-2 border-white/15 object-cover shadow-lg">
                            <div id="avatar-initials" class="flex h-28 w-28 items-center justify-center rounded-full border-2 border-white/15 bg-gradient-to-br from-red-900/60 to-slate-900 text-3xl font-bold text-white/90 shadow-lg">
                                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <label class="cursor-pointer text-xs font-medium text-red-300 hover:text-red-200">
                        <span class="rounded-lg border border-white/15 bg-white/5 px-3 py-1.5">Change photo</span>
                        <input class="sr-only" type="file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif">
                    </label>
                    <p id="avatar-filename" class="max-w-[10rem] truncate text-center text-[10px] text-white/40"></p>
                </div>
            </div>

            <div class="space-y-3.5">
                <div>
                    <label class="mb-1 block text-[11px] font-medium uppercase tracking-wide text-white/45">Name</label>
                    <input class="input-dark py-2 text-sm" type="text" name="name" value="{{ old('name', $user->name) }}" required>
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-medium uppercase tracking-wide text-white/45">Email</label>
                    <input class="input-dark py-2 text-sm" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-medium uppercase tracking-wide text-white/45">Phone</label>
                    <input class="input-dark py-2 text-sm" type="text" name="phone" value="{{ old('phone', $user->phone) }}">
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-medium uppercase tracking-wide text-white/45">Blood type</label>
                    <select class="input-dark py-2 text-sm" name="blood_type" required>
                        @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $type)
                            <option value="{{ $type }}" @selected(old('blood_type', $user->blood_type) === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-[11px] font-medium uppercase tracking-wide text-white/45">Gender</label>
                        <select class="input-dark py-2 text-sm" name="gender">
                            <option value="">Prefer not to say</option>
                            @foreach (['female', 'male', 'other'] as $g)
                                <option value="{{ $g }}" @selected(old('gender', $user->gender) === $g)>{{ ucfirst($g) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-[11px] font-medium uppercase tracking-wide text-white/45">Birth date</label>
                        <input class="input-dark py-2 text-sm" type="date" name="birth_date" value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}">
                    </div>
                </div>
                <div>
                    <label class="mb-1 block text-[11px] font-medium uppercase tracking-wide text-white/45">Address</label>
                    <textarea class="input-dark min-h-[88px] py-2 text-sm" name="address">{{ old('address', $user->address) }}</textarea>
                </div>
            </div>
        </form>

        <div class="mt-5 flex w-full max-w-md flex-wrap items-center justify-center gap-3 sm:max-w-lg">
            <button type="submit" form="profile-form" class="btn-primary min-w-[140px] px-6 py-2.5 text-sm">Save changes</button>
            <form method="post" action="{{ route('logout') }}" class="inline">
                @csrf
                <input type="hidden" name="portal" value="donor">
                <button type="submit" class="btn-ghost min-w-[120px] border-red-500/35 px-6 py-2.5 text-sm font-semibold text-red-200 hover:border-red-400/50 hover:bg-red-950/30 hover:text-red-100">Log out</button>
            </form>
        </div>
    </div>

    <script>
        document.querySelector('#profile-form input[name="avatar"]')?.addEventListener('change', function () {
            const file = this.files?.[0];
            const nameEl = document.getElementById('avatar-filename');
            if (nameEl) nameEl.textContent = file?.name ?? '';

            if (!file || !file.type.startsWith('image/')) return;

            const img = document.getElementById('avatar-img');
            const initials = document.getElementById('avatar-initials');
            if (!img) return;

            const url = URL.createObjectURL(file);
            img.src = url;
            img.classList.remove('hidden');
            initials?.classList.add('hidden');
            img.onload = () => URL.revokeObjectURL(url);
        });
    </script>
@endsection
