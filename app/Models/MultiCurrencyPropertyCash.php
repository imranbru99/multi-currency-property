<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyPropertyCash extends Model
{
    protected $table = 'b0446_cash';

    protected $fillable = ['reference_code', 'chase_on', 'receipt_sent', 'late_fee', 'paid_amount', 'method_name'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
