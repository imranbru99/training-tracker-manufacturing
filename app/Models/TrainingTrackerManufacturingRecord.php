<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingTrackerManufacturingRecord extends Model
{
    protected $table = 'b0181_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'plant_note', 'due_on', 'condition_note'];

    protected $casts = ['due_on' => 'date'];
}
