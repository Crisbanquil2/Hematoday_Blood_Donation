<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    /** Statuses shown in admin Request tab and on the donor schedule page. */
    public const REQUEST_STATUSES = ['pending', 'finding', 'approved', 'rejected'];

    /** Blocks submitting another schedule request while one is in progress. */
    public const IN_PROGRESS_STATUSES = ['pending', 'finding', 'approved'];

    protected $fillable = [
        'user_id',
        'hospital_id',
        'blood_request_id',
        'donation_date',
        'volume_ml',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'donation_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function hospital(): BelongsTo
    {
        return $this->belongsTo(Hospital::class);
    }

    public function bloodRequest(): BelongsTo
    {
        return $this->belongsTo(BloodRequest::class);
    }

    public function isActiveRequest(): bool
    {
        return in_array($this->status, self::REQUEST_STATUSES, true);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Pending review',
            'finding' => 'Finding slot',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'completed' => 'Completed',
            default => ucfirst($this->status),
        };
    }
}
