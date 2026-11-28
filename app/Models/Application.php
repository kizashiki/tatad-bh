<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Application extends Model
{
    public const STATUSES = ['pending' => 'Pending', 'approved' => 'Approved', 'declined' => 'Declined'];
    public const CURRENT_STATUSES = ['Student', 'Employed', 'Self-employed'];

    protected $fillable = [
        'reference', 'room_id', 'full_name', 'age', 'contact_number', 'email',
        'current_status', 'school_or_work', 'home_address', 'move_in_date',
        'emergency_name', 'emergency_contact', 'status', 'owner_note', 'decided_at', 'user_id',
    ];

    protected function casts(): array
    {
        return [
            'move_in_date' => 'date',
            'decided_at' => 'datetime',
            'age' => 'integer',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tenancy(): HasOne
    {
        return $this->hasOne(Tenancy::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function statusStyle(): string
    {
        return match ($this->status) {
            'approved' => 'status-green',
            'declined' => 'status-red',
            default => 'status-amber',
        };
    }

    public static function newReference(): string
    {
        do {
            $ref = 'TBH-'.now()->format('Y').'-'.str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        } while (static::where('reference', $ref)->exists());

        return $ref;
    }
}
