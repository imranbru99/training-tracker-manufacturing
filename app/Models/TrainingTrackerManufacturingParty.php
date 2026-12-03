<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingTrackerManufacturingParty extends Model
{
    protected $table = 'b0181_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'reference_code', 'owner_name', 'handler_name'];

    protected $casts = [];
}
