<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AllInOneBusinessDiary extends Model
{
    protected $table = 'b0922_diary';

    protected $fillable = ['entry_title', 'happened_on', 'owner_name', 'location_name', 'closed_flag', 'entry_body'];

    protected $casts = ['happened_on' => 'date', 'closed_flag' => 'boolean'];
}
