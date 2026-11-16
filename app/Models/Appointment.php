<?php

namespace App\Models;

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

}
