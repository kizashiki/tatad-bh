<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_OWNER = 'owner';
    public const ROLE_TENANT = 'tenant';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'tenant_code',
        'phone',
        'must_change_password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'must_change_password' => 'boolean',
        ];
    }

    public function isOwner(): bool
    {
        return $this->role === self::ROLE_OWNER;
    }

    public function isTenant(): bool
    {
        return $this->role === self::ROLE_TENANT;
    }

    public function tenancies(): HasMany
    {
        return $this->hasMany(Tenancy::class);
    }

    public function activeTenancy(): HasOne
    {
        return $this->hasOne(Tenancy::class)->where('status', 'active')->latestOfMany();
    }

    public function concerns(): HasMany
    {
        return $this->hasMany(Concern::class);
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));
        $first = mb_substr($parts[0] ?? '', 0, 1);
        $last = count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '';

        return mb_strtoupper($first.$last);
    }

    public function firstName(): string
    {
        return explode(' ', trim($this->name))[0];
    }

    public static function nextTenantCode(): string
    {
        $last = static::whereNotNull('tenant_code')->orderByDesc('id')->value('tenant_code');
        $n = $last ? ((int) substr($last, -4)) + 1 : 1;

        do {
            $code = 'TBH-'.str_pad((string) $n, 4, '0', STR_PAD_LEFT);
            $n++;
        } while (static::where('tenant_code', $code)->exists());

        return $code;
    }
}
