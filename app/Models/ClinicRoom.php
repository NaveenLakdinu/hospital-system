<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClinicRoom extends Model
{
    use HasFactory;

    protected $table = 'clinic_rooms';

    protected $fillable = [
        'room_number',
        'name',
        'floor',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'is_available' => 'boolean',
        ];
    }
}
