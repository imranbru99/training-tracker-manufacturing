<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingTrackerManufacturingDiary extends Model
{
    protected $table = 'b0181_diary';

    protected $fillable = ['next_step', 'diary_note', 'happened_on', 'happened_at', 'minutes_spent', 'cost_impact'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime', 'cost_impact' => 'decimal:2'];
}
