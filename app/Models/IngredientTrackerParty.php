<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IngredientTrackerParty extends Model
{
    protected $table = 'b0092_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'house_account', 'due_on', 'condition_note'];

    protected $casts = ['house_account' => 'boolean', 'due_on' => 'date'];
}
