<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AllInOneBusinessParty extends Model
{
    protected $table = 'b0922_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'account_note', 'handler_name', 'sequence_no'];

    protected $casts = [];
}
