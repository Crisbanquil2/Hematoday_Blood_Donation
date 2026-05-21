<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $user = $this->currentDonor();
        $this->migrateAvatarToPublic($user);

        return view('user.profile', ['user' => $user->fresh()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $this->currentDonor();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'phone' => ['nullable', 'string', 'max:32'],
            'blood_type' => ['required', 'string', 'max:8'],
            'gender' => ['nullable', 'string', 'max:16'],
            'birth_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'max:3072'],
        ]);

        if ($request->hasFile('avatar')) {
            $this->deleteAvatarFile($user->avatar_path);

            $file = $request->file('avatar');
            $filename = Str::ulid().'.'.$file->guessExtension();
            $directory = public_path('avatars');

            if (! File::isDirectory($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            $file->move($directory, $filename);
            $user->avatar_path = 'avatars/'.$filename;
        }

        $user->fill(collect($data)->except('avatar')->all());
        $user->save();

        return back()->with('status', 'Profile updated.');
    }

    private function currentDonor(): \App\Models\User
    {
        return \App\Models\User::query()->findOrFail(Auth::id());
    }

    private function migrateAvatarToPublic(\App\Models\User $user): void
    {
        if (! $user->avatar_path || file_exists(public_path($user->avatar_path))) {
            return;
        }

        if (! Storage::disk('public')->exists($user->avatar_path)) {
            return;
        }

        $destination = public_path($user->avatar_path);
        File::ensureDirectoryExists(dirname($destination));
        File::copy(Storage::disk('public')->path($user->avatar_path), $destination);
    }

    private function deleteAvatarFile(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (file_exists(public_path($path))) {
            File::delete(public_path($path));

            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
