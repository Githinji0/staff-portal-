<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaySlip extends Model
{
    protected $table = 'payslips';

    protected $fillable = [
        'user_id', 'pay_period', 'gross_pay', 'deductions',
        'net_pay', 'file_path', 'status', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'pay_period' => 'date',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PayslipItem::class);
    }

    public function setGrossPayAttribute($value)
    {
        $this->attributes['gross_pay'] = encrypt((string) $value);
    }

    public function getGrossPayAttribute($value)
    {
        return $value ? decrypt($value) : null;
    }

    public function setDeductionsAttribute($value)
    {
        $this->attributes['deductions'] = encrypt((string) $value);
    }

    public function getDeductionsAttribute($value)
    {
        return $value ? decrypt($value) : null;
    }

    public function setNetPayAttribute($value)
    {
        $this->attributes['net_pay'] = encrypt((string) $value);
    }

    public function getNetPayAttribute($value)
    {
        return $value ? decrypt($value) : null;
    }
}
