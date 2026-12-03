<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalMeetingNotesSupply extends Model
{
    protected $table = 'b0679_supply';

    protected $fillable = ['item_name', 'pack_qty', 'next_delivery', 'contact_name', 'quality_ok', 'warehouse_name'];

    protected $casts = ['next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
