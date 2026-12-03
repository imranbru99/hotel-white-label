<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelWhiteLabelCash extends Model
{
    protected $table = 'b0588_cash';

    protected $fillable = ['money_title', 'net_amount', 'tax_amount', 'paid_amount', 'chase_on', 'currency_code'];

    protected $casts = ['net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'chase_on' => 'date'];
}
