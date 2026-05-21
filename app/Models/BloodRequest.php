<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BloodRequest extends Model
{
    protected $fillable = [
        'hospital_id',
        'blood_type',
        'units_needed',
        'units_fulfilled',
        'status',
        'urgency',
        'notes',
    ];

    public function hospital(): BelongsTo
    {
        return $this->belongsTo(Hospital::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }
}
