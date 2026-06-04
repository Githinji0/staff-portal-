<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Kpi extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'slug', 'description', 'unit', 'target_value', 'weight', 'period_type', 'is_active'];

    protected function casts(): array
    {
        return [
            'target_value' => 'decimal:2',
            'weight' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(fn($kpi) => $kpi->slug ??= Str::slug($kpi->name));
    }

    public function entries()
    {
        return $this->hasMany(KpiEntry::class);
    }
}
