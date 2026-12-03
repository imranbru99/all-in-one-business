<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AllInOneBusinessRecord extends Model
{
    protected $table = 'b0922_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'location_name', 'balance_due', 'renewal_on'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'balance_due' => 'decimal:2', 'renewal_on' => 'date'];
}
