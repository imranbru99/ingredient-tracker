<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IngredientTrackerCrew extends Model
{
    protected $table = 'b0092_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'hired_on', 'active_crew', 'badge_code', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'active_crew' => 'boolean'];
}
