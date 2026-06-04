<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayslipItem extends Model
{
    protected $table = 'payslip_items';

    public $timestamps = false;

    protected $fillable = ['payslip_id', 'name', 'type', 'amount'];

    public function payslip(): BelongsTo
    {
        return $this->belongsTo(PaySlip::class);
    }

    public function setAmountAttribute($value)
    {
        $this->attributes['amount'] = encrypt((string) $value);
    }

    public function getAmountAttribute($value)
    {
        return $value ? decrypt($value) : null;
    }
}
