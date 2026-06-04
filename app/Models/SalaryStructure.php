<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalaryStructure extends Model
{
    protected $table = 'salary_structures';

    protected $fillable = ['user_id', 'base_salary', 'currency', 'payment_cycle'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function setBaseSalaryAttribute($value)
    {
        $this->attributes['base_salary'] = encrypt($value);
    }

    public function getBaseSalaryAttribute($value)
    {
        return $value ? decrypt($value) : null;
    }
}
