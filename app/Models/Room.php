<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    public const TYPES = ['single' => 'Single Room', 'shared' => 'Shared Room'];
    public const STATUSES = ['available' => 'Available', 'reserved' => 'Reserved', 'unavailable' => 'Under renovation'];

    protected $fillable = [
        'number', 'floor', 'plan_slot', 'type', 'capacity', 'monthly_rent', 'location_note',
        'description', 'amenities', 'photo_path', 'status', 'status_note',
    ];

    protected function casts(): array
    {
        return [
            'floor' => 'integer',
            'capacity' => 'integer',
            'monthly_rent' => 'decimal:2',
            'amenities' => 'array',
        ];
    }

    public function tenancies(): HasMany
    {
        return $this->hasMany(Tenancy::class);
    }

    public function activeTenancies(): HasMany
    {
        return $this->hasMany(Tenancy::class)->where('status', 'active');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function scopeWithOccupancy(Builder $query): Builder
    {
        return $query->withCount(['activeTenancies as occupants_count']);
    }

    public static function floorLabel(int $floor): string
    {
        return match ($floor) {
            1 => 'Ground Floor',
            2 => '2nd Floor',
            3 => '3rd Floor',
            default => $floor.'th Floor',
        };
    }

    public static function floorBadge(int $floor): string
    {
        return $floor === 1 ? 'G' : (string) $floor;
    }

    public function getFloorLabelAttribute(): string
    {
        return static::floorLabel($this->floor);
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? ucfirst($this->type);
    }

    public function getDisplayNameAttribute(): string
    {
        return 'Room '.$this->number;
    }

    public function getLocationAttribute(): string
    {
        return $this->floor_label.($this->location_note ? ' · '.$this->location_note : '');
    }

    public function occupants(): int
    {
        return $this->occupants_count ?? $this->activeTenancies()->count();
    }

    public function slotsLeft(): int
    {
        return max(0, $this->capacity - $this->occupants());
    }

    public function isFull(): bool
    {
        return $this->slotsLeft() === 0;
    }

    /** Whether the public can apply for this room right now. */
    public function isBookable(): bool
    {
        return $this->status === 'available' && ! $this->isFull();
    }

    /** Public-facing availability label. */
    public function availabilityLabel(): string
    {
        if ($this->status === 'unavailable') {
            return 'Under renovation';
        }
        if ($this->status === 'reserved') {
            return 'Reserved';
        }
        if ($this->isFull()) {
            return 'Occupied';
        }
        if ($this->capacity > 1 && $this->occupants() > 0) {
            $left = $this->slotsLeft();

            return $left.' slot'.($left > 1 ? 's' : '').' left';
        }

        return 'Available';
    }

    public function availabilityStyle(): string
    {
        return match ($this->availabilityLabel()) {
            'Under renovation' => 'status-red',
            'Reserved' => 'status-amber',
            'Occupied' => 'status-gray',
            default => 'status-green',
        };
    }

    /** Floor plan legend: available | unavailable (full or reserved) | renovation */
    public function planState(): string
    {
        if ($this->status === 'unavailable') {
            return 'renovation';
        }

        return $this->isBookable() ? 'available' : 'unavailable';
    }

    /** The owner's uploaded photo, or a line drawing that matches the room type. */
    public function photoUrl(): string
    {
        if ($this->photo_path) {
            return asset($this->photo_path);
        }

        return asset($this->graphicPath());
    }

    /** single.svg (1 bed), shared.svg (2 beds) or bunk.svg (3+ beds). */
    public function graphicPath(): string
    {
        if ($this->type === 'single' || (int) $this->capacity <= 1) {
            return 'images/rooms/single.svg';
        }

        return (int) $this->capacity >= 3 ? 'images/rooms/bunk.svg' : 'images/rooms/shared.svg';
    }

    /** Extra pictures for the room page: the type drawing next to an uploaded photo. */
    public function galleryUrls(): array
    {
        return $this->photo_path ? [asset($this->graphicPath())] : [];
    }
}
