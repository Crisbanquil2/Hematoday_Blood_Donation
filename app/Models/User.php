<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'phone',
    'blood_type',
    'gender',
    'birth_date',
    'address',
    'id_type',
    'id_number',
    'avatar_path',
    'medical_history',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isDonor(): bool
    {
        return $this->role === 'donor';
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birth_date' => 'date',
            'medical_history' => 'array',
        ];
    }

    public function identificationComplete(): bool
    {
        return filled($this->id_type) && filled($this->id_number);
    }

    public function medicalScreeningComplete(): bool
    {
        return is_array($this->medical_history) && count($this->medical_history) > 0;
    }

    public function avatarPublicUrl(): ?string
    {
        if (! $this->avatar_path) {
            return null;
        }

        if (file_exists(public_path($this->avatar_path))) {
            return asset($this->avatar_path).'?v='.($this->updated_at?->timestamp ?? time());
        }

        if (Storage::disk('public')->exists($this->avatar_path)) {
            return asset('storage/'.$this->avatar_path).'?v='.($this->updated_at?->timestamp ?? time());
        }

        return null;
    }
}
