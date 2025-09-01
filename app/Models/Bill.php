<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $fillable = [
        'customer_name',
        'customer_email',
        'bill_date',
        'subtotal',
        'tax_total',
        'total',
    ];

    protected $casts = [
        'bill_date' => 'date',
        'subtotal'  => 'decimal:2',
        'tax_total' => 'decimal:2',
        'total'     => 'decimal:2',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(BillItem::class);
    }
}
