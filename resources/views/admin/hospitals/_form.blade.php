@php
    $editing = $hospital->exists;
@endphp
<div class="grid gap-4 md:grid-cols-2">
    <div class="md:col-span-2">
        <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-white/50">Hospital name</label>
        <input class="input-dark" type="text" name="name" value="{{ old('name', $hospital->name) }}" required>
    </div>
    <div class="md:col-span-2">
        <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-white/50">Address</label>
        <textarea class="input-dark min-h-[80px]" name="address">{{ old('address', $hospital->address) }}</textarea>
    </div>
    <div>
        <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-white/50">Phone</label>
        <input class="input-dark" type="text" name="phone" value="{{ old('phone', $hospital->phone) }}">
    </div>
    <div>
        <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-white/50">Email</label>
        <input class="input-dark" type="email" name="email" value="{{ old('email', $hospital->email) }}">
    </div>
    <div class="md:col-span-2">
        <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-white/50">Operating hours</label>
        <textarea class="input-dark min-h-[80px]" name="operating_hours">{{ old('operating_hours', $hospital->operating_hours) }}</textarea>
    </div>
    <div>
        <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-white/50">Status</label>
        <select class="input-dark" name="is_active" required>
            <option value="1" @selected((string) old('is_active', $hospital->exists ? ($hospital->is_active ? '1' : '0') : '1') === '1')>Active</option>
            <option value="0" @selected((string) old('is_active', $hospital->exists ? ($hospital->is_active ? '1' : '0') : '1') === '0')>Inactive</option>
        </select>
    </div>
</div>
<div class="mt-6 flex flex-wrap gap-3">
    <button class="btn-primary px-6 py-2 text-sm" type="submit">{{ $editing ? 'Save changes' : 'Create hospital' }}</button>
    <a class="btn-ghost px-6 py-2 text-sm" href="{{ route('admin.hospitals.index') }}">Cancel</a>
</div>
