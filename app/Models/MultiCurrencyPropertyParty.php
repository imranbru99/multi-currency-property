<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyPropertyParty extends Model
{
    protected $table = 'b0446_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'account_note', 'due_on', 'window_end'];

    protected $casts = ['credit_ok' => 'boolean', 'due_on' => 'date', 'window_end' => 'datetime'];
}
