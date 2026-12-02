<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IngredientTrackerSupply extends Model
{
    protected $table = 'b0092_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'next_delivery', 'contract_until', 'warehouse_name', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date'];
}
