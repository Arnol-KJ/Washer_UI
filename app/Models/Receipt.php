<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Receipt extends Model
{
    use HasFactory;

    protected $fillable = [
        'payId',
        'customerName',
        'customerEmail',
        'customerPhone',
        'paymentId',
        'confirmId',
        'transactionDateandTime',
        'transactionAmount',
        'transactionFee',
        'transactionTax',
        'transactionStatus',
        'bankCode',
        'espid',
        'store_id'
    ];

    /**
     * Get the machine that owns the Receipt
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class, 'espid', 'espid');
    }

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id', 'store_id');
    }
}
