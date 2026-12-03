<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyPropertySupply extends Model
{
    protected $table = 'b0446_supply';

    protected $fillable = ['supplier_name', 'item_name', 'sku_code', 'last_cost', 'next_delivery', 'warehouse_name'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date'];
}
