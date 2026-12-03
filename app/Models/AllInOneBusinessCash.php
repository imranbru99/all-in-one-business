<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AllInOneBusinessCash extends Model
{
    protected $table = 'b0922_cash';

    protected $fillable = ['reference_code', 'chase_on', 'currency_code', 'approved_flag', 'money_note', 'paid_amount'];

    protected $casts = ['chase_on' => 'date', 'approved_flag' => 'boolean', 'paid_amount' => 'decimal:2'];
}
