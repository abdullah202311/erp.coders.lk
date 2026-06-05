<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Reminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'type',
        'remind_at',
        'status',
        'email_enabled',
        'message',
    ];

    protected function casts(): array
    {
        return [
            'remind_at' => 'datetime',
            'email_enabled' => 'boolean',
        ];
    }

    public function remindable(): MorphTo
    {
        return $this->morphTo();
    }
}
