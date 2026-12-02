<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IngredientTrackerDiary extends Model
{
    protected $table = 'b0092_diary';

    protected $fillable = ['entry_title', 'owner_name', 'attachment_ref', 'cost_impact', 'public_flag', 'next_step'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
