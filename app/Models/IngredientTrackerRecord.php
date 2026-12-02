<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IngredientTrackerRecord extends Model
{
    protected $table = 'b0092_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'opened_on', 'quantity_count', 'balance_due'];

    protected $casts = ['opened_on' => 'date', 'balance_due' => 'decimal:2'];
}
