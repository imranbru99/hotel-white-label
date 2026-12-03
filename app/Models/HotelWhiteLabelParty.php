<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelWhiteLabelParty extends Model
{
    protected $table = 'b0588_party';

    protected $fillable = ['guest_name', 'folio_no', 'nights', 'location_name', 'balance_due', 'external_ref'];

    protected $casts = ['balance_due' => 'decimal:2'];
}
