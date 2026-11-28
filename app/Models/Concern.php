<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Concern extends Model
{
    public const CATEGORIES = ['General', 'Payment', 'Maintenance', 'Visitor', 'Other'];

    protected $fillable = ['user_id', 'subject', 'category', 'status', 'last_message_at'];

    protected function casts(): array
    {
        return ['last_message_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ConcernMessage::class)->orderBy('created_at')->orderBy('id');
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(ConcernMessage::class)->latestOfMany();
    }

    /** Messages not yet read by the given user (i.e. sent by the other side). */
    public function unreadFor(User $user): int
    {
        return $this->messages()->where('user_id', '!=', $user->id)->whereNull('read_at')->count();
    }

    public function markReadFor(User $user): void
    {
        $this->messages()->where('user_id', '!=', $user->id)->whereNull('read_at')->update(['read_at' => now()]);
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }
}
