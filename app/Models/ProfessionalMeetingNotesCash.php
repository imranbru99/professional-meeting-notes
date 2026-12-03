<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalMeetingNotesCash extends Model
{
    protected $table = 'b0679_cash';

    protected $fillable = ['payer_name', 'due_on', 'net_amount', 'paid_amount', 'reference_code', 'currency_code'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
