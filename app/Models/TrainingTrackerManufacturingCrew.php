<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingTrackerManufacturingCrew extends Model
{
    protected $table = 'b0181_crew';

    protected $fillable = ['role_title', 'shift_name', 'hired_on', 'station_name', 'skill_name', 'overtime_ok'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
