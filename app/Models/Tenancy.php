<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A tenant's stay in a room.
 *
 * Billing rule (walk-in payments, no cron needed):
 *   rent is charged once per calendar month, from the start month up to the
 *   current month (or the end month for an ended stay), inclusive.
 *   balance = months billed × monthly rent − total payments.
 *   Each month's rent is due on `due_day` of that month.
 */
class Tenancy extends Model
{
    protected $fillable = [
        'user_id', 'room_id', 'application_id', 'monthly_rent',
        'start_date', 'end_date', 'due_day', 'status',
    ];

    protected function casts(): array
    {
        return [
            'monthly_rent' => 'decimal:2',
            'start_date' => 'date',
            'end_date' => 'date',
            'due_day' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /** Payments newest first, for ledgers. */
    public function paymentHistory()
    {
        return $this->payments()->orderByDesc('paid_on')->orderByDesc('id')->get();
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    private function today(): CarbonImmutable
    {
        return CarbonImmutable::today();
    }

    private function billingEnd(): CarbonImmutable
    {
        $today = $this->today();
        if ($this->end_date && $this->end_date->lt($today)) {
            return CarbonImmutable::parse($this->end_date);
        }

        return $today;
    }

    public function monthsBilled(): int
    {
        $start = CarbonImmutable::parse($this->start_date)->startOfMonth();
        $end = $this->billingEnd()->startOfMonth();

        if ($end->lt($start)) {
            return 0; // move-in is in the future
        }

        return (int) $start->diffInMonths($end) + 1;
    }

    public function totalBilled(): float
    {
        return $this->monthsBilled() * (float) $this->monthly_rent;
    }

    public function totalPaid(): float
    {
        if (array_key_exists('payments_sum_amount', $this->attributes)) {
            return (float) $this->attributes['payments_sum_amount'];
        }

        return (float) $this->payments()->sum('amount');
    }

    public function balance(): float
    {
        return round($this->totalBilled() - $this->totalPaid(), 2);
    }

    public function dueDateFor(CarbonImmutable $month): CarbonImmutable
    {
        $month = $month->startOfMonth();

        return $month->setDay(min($this->due_day, $month->daysInMonth));
    }

    /** Due date of the oldest unpaid month, or next month's due date when fully paid. */
    public function nextDueDate(): ?CarbonImmutable
    {
        $rent = (float) $this->monthly_rent;
        $start = CarbonImmutable::parse($this->start_date)->startOfMonth();

        if ($this->monthsBilled() === 0) {
            return $this->dueDateFor($start);
        }
        if (! $this->isActive() && $this->balance() <= 0) {
            return null;
        }

        $current = $this->billingEnd()->startOfMonth();
        $balance = $this->balance();

        if ($balance <= 0 || $rent <= 0) {
            return $this->dueDateFor($current->addMonth());
        }

        $unpaidMonths = (int) ceil($balance / $rent);
        $oldest = $current->subMonths($unpaidMonths - 1);
        if ($oldest->lt($start)) {
            $oldest = $start;
        }

        return $this->dueDateFor($oldest);
    }

    /** Paid | Due soon | Upcoming | Overdue */
    public function paymentStatus(): string
    {
        if ($this->balance() <= 0) {
            return 'Paid';
        }
        $due = $this->nextDueDate();
        $today = $this->today();

        if ($due && $due->lt($today)) {
            return 'Overdue';
        }
        if ($due && $today->diffInDays($due) <= 7) {
            return 'Due soon';
        }

        return 'Upcoming';
    }

    public function paymentStyle(): string
    {
        return match ($this->paymentStatus()) {
            'Paid' => 'status-green',
            'Overdue' => 'status-red',
            'Upcoming' => 'status-gray',
            default => 'status-amber',
        };
    }

    public function daysUntilDue(): ?int
    {
        $due = $this->nextDueDate();

        return $due ? (int) $this->today()->diffInDays($due, false) : null;
    }
}
