<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalMeetingNotesDiary extends Model
{
    protected $table = 'b0679_diary';

    protected $fillable = ['owner_name', 'severity', 'minutes_spent', 'next_step', 'diary_note', 'happened_on'];

    protected $casts = ['happened_on' => 'date'];
}
