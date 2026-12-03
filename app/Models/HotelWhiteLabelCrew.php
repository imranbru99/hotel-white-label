<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelWhiteLabelCrew extends Model
{
    protected $table = 'b0588_crew';

    protected $fillable = ['crew_name', 'phone_no', 'hours_week', 'station_name', 'skill_name', 'language_name'];

    protected $casts = [];
}
