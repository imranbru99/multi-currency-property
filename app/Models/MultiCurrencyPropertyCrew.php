<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyPropertyCrew extends Model
{
    protected $table = 'b0446_crew';

    protected $fillable = ['station_name', 'badge_code', 'crew_note', 'emergency_name', 'language_name', 'active_crew'];

    protected $casts = ['active_crew' => 'boolean'];
}
