<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AllInOneBusinessCrew extends Model
{
    protected $table = 'b0922_crew';

    protected $fillable = ['crew_name', 'role_title', 'shift_name', 'hourly_rate', 'active_crew', 'badge_code'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
