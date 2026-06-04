<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiEntry extends Model
{
    protected $fillable = ['kpi_id', 'user_id', 'assigned_by', 'target_value', 'actual_value', 'weight', 'period', 'rating', 'score_percentage', 'notes'];

    protected function casts(): array
    {
        return [
            'target_value' => 'decimal:2',
            'actual_value' => 'decimal:2',
            'weight' => 'decimal:2',
            'score_percentage' => 'decimal:2',
        ];
    }

    public function kpi()
    {
        return $this->belongsTo(Kpi::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
