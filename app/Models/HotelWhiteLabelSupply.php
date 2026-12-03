<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelWhiteLabelSupply extends Model
{
    protected $table = 'b0588_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'contact_name', 'contract_until', 'tax_number', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
