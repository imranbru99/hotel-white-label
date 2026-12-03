<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelWhiteLabelRecord extends Model
{
    protected $table = 'b0588_record';

    protected $fillable = ['folio_no', 'room_code', 'checked_in', 'quantity_count', 'window_end', 'tax_amount'];

    protected $casts = ['checked_in' => 'boolean', 'window_end' => 'datetime', 'tax_amount' => 'decimal:2'];
}
