<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillItem extends Model
{
    protected $fillable = [
        'bill_id',
        'product_name',
        'price',
        'quantity',
        'tax_percent',
        'line_subtotal',
        'line_tax',
        'line_total',
    ];

    protected $casts = [
        'price'        => 'decimal:2',
        'tax_percent'  => 'decimal:2',
        'line_subtotal'=> 'decimal:2',
        'line_tax'     => 'decimal:2',
        'line_total'   => 'decimal:2',
    ];

    public function bill(): BelongsTo
    {
        return $this->belongsTo(Bill::class);
    }
}
