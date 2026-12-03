<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyPropertyDiary extends Model
{
    protected $table = 'b0446_diary';

    protected $fillable = ['entry_title', 'happened_on', 'happened_at', 'entry_body', 'witness_name', 'public_flag'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime', 'public_flag' => 'boolean'];
}
