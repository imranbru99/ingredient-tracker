<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IngredientTrackerCash extends Model
{
    protected $table = 'b0092_cash';

    protected $fillable = ['money_title', 'due_on', 'net_amount', 'method_name', 'reference_code', 'money_note'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2'];
}
