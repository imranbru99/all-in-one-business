<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AllInOneBusinessSupply extends Model
{
    protected $table = 'b0922_supply';

    protected $fillable = ['supplier_name', 'item_name', 'sku_code', 'lead_days', 'tax_number', 'currency_code'];

    protected $casts = [];
}
