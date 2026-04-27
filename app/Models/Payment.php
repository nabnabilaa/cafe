<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'order_id','method','gateway','gateway_order_id',
        'gateway_transaction_id','snap_token','payment_url',
        'amount','status','gateway_response','paid_at','expired_at',
    ];

    protected $casts = [
        'amount'           => 'integer',
        'gateway_response' => 'array',
        'paid_at'          => 'datetime',
        'expired_at'       => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function markAsPaid(array $gatewayData = []): void
    {
        $this->update([
            'status'               => 'paid',
            'paid_at'              => now(),
            'gateway_response'     => $gatewayData,
            'method'               => $gatewayData['payment_type'] ?? $this->method,
            'gateway_transaction_id' => $gatewayData['transaction_id'] ?? null,
        ]);
        $this->order->update(['status' => 'paid', 'kitchen_status' => 'queued']);
    }
}
