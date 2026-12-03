<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingTrackerManufacturingSupply extends Model
{
    protected $table = 'b0181_supply';

    protected $fillable = ['item_name', 'sku_code', 'next_delivery', 'quality_ok', 'warehouse_name', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
