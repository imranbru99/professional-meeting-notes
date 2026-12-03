<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalMeetingNotesParty extends Model
{
    protected $table = 'b0679_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'quantity_count', 'approved_flag', 'renewal_on'];

    protected $casts = ['approved_flag' => 'boolean', 'renewal_on' => 'date'];
}
