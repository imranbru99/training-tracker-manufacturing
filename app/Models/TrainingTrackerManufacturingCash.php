<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingTrackerManufacturingCash extends Model
{
    protected $table = 'b0181_cash';

    protected $fillable = ['payer_name', 'issued_on', 'net_amount', 'method_name', 'receipt_sent', 'currency_code'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
