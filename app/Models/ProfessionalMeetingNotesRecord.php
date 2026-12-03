<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalMeetingNotesRecord extends Model
{
    protected $table = 'b0679_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'owner_name', 'location_name', 'source_name'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2'];
}
