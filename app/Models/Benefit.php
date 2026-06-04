<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Benefit extends Model
{
    protected $fillable = [
        'name', 'description', 'type', 'provider',
        'coverage_amount', 'is_active',
    ];

    public function assignments(): HasMany
    {
        return $this->hasMany(BenefitAssignment::class);
    }
}
