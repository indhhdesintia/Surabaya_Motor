<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = [
        'branch_id',
        'user_id',
        'invoice_number',
        'transaction_type',
        'service_status',
        'customer_name',
        'customer_phone',
        'vehicle_model',
        'plate_number',
        'mechanic_name',
        'notes',
        'subtotal_items',
        'subtotal_service',
        'total_amount',
        'paid_amount',
        'change_amount',
    ];

    protected $casts = [
        'subtotal_items' => 'decimal:2',
        'subtotal_service' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'change_amount' => 'decimal:2',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }
}