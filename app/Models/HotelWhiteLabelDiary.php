<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelWhiteLabelDiary extends Model
{
    protected $table = 'b0588_diary';

    protected $fillable = ['entry_title', 'follow_up_on', 'entry_body', 'severity', 'witness_name', 'minutes_spent'];

    protected $casts = ['follow_up_on' => 'date'];
}
