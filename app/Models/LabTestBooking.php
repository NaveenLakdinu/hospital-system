<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LabTestBooking extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'Pending';
    public const STATUS_CONFIRMED = 'Confirmed';
    public const STATUS_SAMPLE_COLLECTED = 'Sample Collected';
    public const STATUS_COMPLETED = 'Completed';
    public const STATUS_CANCELLED = 'Cancelled';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_CONFIRMED,
        self::STATUS_SAMPLE_COLLECTED,
        self::STATUS_COMPLETED,
        self::STATUS_CANCELLED,
    ];

    protected $table = 'lab_test_bookings';

    protected $fillable = [
        'user_id',
        'reference_no',
        'test_name',
        'category',
        'booking_date',
        'status',
        'staff_notes',
        'completed_at',
        'result',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'completed_at' => 'datetime',
    ];

    /**
     * Normalize status strings across formats (e.g. sample_collected -> Sample Collected).
     */
    public static function normalizeStatus(?string $status): string
    {
        return static::parseStatus($status) ?? self::STATUS_PENDING;
    }

    public static function parseStatus(?string $status): ?string
    {
        return match (strtolower(str_replace(['_', '-'], ' ', trim((string) $status)))) {
            'pending' => self::STATUS_PENDING,
            'confirmed' => self::STATUS_CONFIRMED,
            'sample collected' => self::STATUS_SAMPLE_COLLECTED,
            'completed' => self::STATUS_COMPLETED,
            'cancelled', 'canceled' => self::STATUS_CANCELLED,
            default => null,
        };
    }

    protected function status(): Attribute
    {
        return Attribute::get(fn (string $value) => static::parseStatus($value) ?? $value);
    }

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function allowedStatuses(): array
    {
        $status = static::parseStatus($this->status);

        return match ($status) {
            self::STATUS_PENDING => [
                $status, self::STATUS_CONFIRMED, self::STATUS_SAMPLE_COLLECTED, self::STATUS_CANCELLED,
                ...($this->consultation_id ? [] : [self::STATUS_COMPLETED]),
            ],
            self::STATUS_CONFIRMED => [
                $status, self::STATUS_SAMPLE_COLLECTED, self::STATUS_CANCELLED,
                ...($this->consultation_id ? [] : [self::STATUS_COMPLETED]),
            ],
            self::STATUS_SAMPLE_COLLECTED => [$status, self::STATUS_COMPLETED],
            self::STATUS_COMPLETED, self::STATUS_CANCELLED => [$status],
            default => [],
        };
    }

    /**
     * Get the user who booked this test.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Alias for user representing patient.
     */
    public function patient(): BelongsTo
    {
        return $this->user();
    }

    /**
     * Scopes for statuses
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeConfirmed(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_CONFIRMED);
    }

    public function scopeSampleCollected(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_SAMPLE_COLLECTED);
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    public function scopeCancelled(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_CANCELLED);
    }

    /**
     * Status badge styling class accessor.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'bg-amber-100 text-amber-800 border-amber-200',
            self::STATUS_CONFIRMED => 'bg-blue-100 text-blue-800 border-blue-200',
            self::STATUS_SAMPLE_COLLECTED => 'bg-purple-100 text-purple-800 border-purple-200',
            self::STATUS_COMPLETED => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::STATUS_CANCELLED => 'bg-rose-100 text-rose-800 border-rose-200',
            default => 'bg-slate-100 text-slate-800 border-slate-200',
        };
    }

    /**
     * Status color name accessor.
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'amber',
            self::STATUS_CONFIRMED => 'blue',
            self::STATUS_SAMPLE_COLLECTED => 'purple',
            self::STATUS_COMPLETED => 'emerald',
            self::STATUS_CANCELLED => 'rose',
            default => 'slate',
        };
    }
}
