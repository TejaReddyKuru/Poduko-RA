<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SleepLog extends Model
{
    protected $fillable = [
        'user_id',
        'sleep_date',
        'duration',
        'quality',
        'screen_time',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
