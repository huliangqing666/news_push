<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WecomMessage extends Model
{
    protected $fillable = [
        'batch_key',
        'batch_seq',
        'batch_total',
        'repeat_interval_seconds',
        'content',
        'scheduled_at',
        'queue',
        'status',
        'queued_at',
        'sent_at',
        'last_response',
        'last_error',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'queued_at' => 'datetime',
        'sent_at' => 'datetime',
    ];
}

