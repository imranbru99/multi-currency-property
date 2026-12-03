<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyPropertyRecord extends Model
{
    protected $table = 'b0446_record';

    protected $fillable = ['property_code', 'address_line', 'available_on', 'property_note', 'asking_price', 'quantity_count'];

    protected $casts = ['available_on' => 'date', 'asking_price' => 'decimal:2'];
}
