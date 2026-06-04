<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Okr extends Model
{
    protected $fillable = [
        'user_id', 'title', 'description', 'key_results',
        'quarter', 'year', 'type', 'status', 'progress',
    ];

    protected function casts(): array
    {
        return [
            'key_results' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
