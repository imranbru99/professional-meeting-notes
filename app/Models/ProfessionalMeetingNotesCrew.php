<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalMeetingNotesCrew extends Model
{
    protected $table = 'b0679_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'hired_on', 'hours_week', 'overtime_ok', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
