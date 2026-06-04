<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id', 'creator_id', 'assignee_id', 'title', 'description',
        'priority', 'status', 'due_date', 'completed_at',
        'planned_date', 'planned_start', 'planned_end',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'datetime',
            'completed_at' => 'datetime',
            'planned_date' => 'date',
            'planned_start' => 'datetime',
            'planned_end' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'company_id');
    }
}
