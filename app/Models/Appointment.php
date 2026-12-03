<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_number',
        'patient_id',
        'doctor_id',
        'appointment_date',
        'appointment_time',
        'token_number',
        'reason_for_visit',
        'status',
        'is_walk_in',
        'consultation_started_at',
        'blood_pressure',
        'temperature',
        'weight',
        'pulse_rate',
        'nurse_notes',
        'nurse_approved_at',
        'approved_by',
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'is_walk_in' => 'boolean',
        'consultation_started_at' => 'datetime',
        'nurse_approved_at' => 'datetime',
    ];

    protected function status(): Attribute
    {
        return Attribute::get(fn (string $value) => match (strtolower($value)) {
            'pending' => 'Pending',
            'confirmed' => 'Confirmed',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            'waiting' => 'waiting',
            default => $value,
        });
    }

    public function canStartConsultation(): bool
    {
        return $this->isNurseApproved() && in_array($this->status, ['Confirmed', 'waiting'], true);
    }

    public function administrativeStatuses(): array
    {
        if ($this->consultation_started_at || $this->isNurseApproved()) {
            return [$this->status];
        }

        return match ($this->status) {
            'Pending' => ['Pending', 'Confirmed', 'Cancelled'],
            'Confirmed' => ['Confirmed', 'Cancelled'],
            default => [$this->status],
        };
    }

    /**
     * Get the patient (User) who booked the appointment.
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    /**
     * Get the doctor for this appointment.
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    /**
     * Get the nurse/staff user who checked in and approved this appointment.
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Determine if this appointment has been verified and approved by a nurse.
     */
    public function isNurseApproved(): bool
    {
        return $this->nurse_approved_at !== null
            || (in_array($this->status, ['waiting', 'Completed'], true) && $this->vitalSign !== null);
    }

    /**
     * Get the prescription associated with this appointment.
     */
    public function prescription(): HasOne
    {
        return $this->hasOne(Prescription::class, 'appointment_id');
    }

    /**
     * Get all prescriptions issued for this appointment.
     */
    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, 'appointment_id');
    }

    /**
     * Get the recorded vital signs for this appointment.
     */
    public function vitalSign(): HasOne
    {
        return $this->hasOne(VitalSign::class);
    }

    /**
     * Scope a query to only include appointments awaiting nurse check-in.
     */
    public function scopePendingNurse($query)
    {
        return $query->whereIn('status', ['Pending', 'Confirmed'])
                     ->whereNull('nurse_approved_at')
                     ->whereNull('consultation_started_at');
    }

    /**
     * Scope a query to only include appointments approved by nurse and ready for doctor.
     */
    public function scopeReadyForDoctor($query)
    {
        return $query->whereNotNull('nurse_approved_at')
                     ->whereIn('status', ['Confirmed', 'waiting', 'In Progress', 'In Consultation']);
    }
}
