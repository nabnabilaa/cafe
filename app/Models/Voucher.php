<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = [
        'code','name','description','type','value',
        'max_discount','min_order','usage_limit','used_count',
        'is_active','starts_at','expires_at',
    ];

    protected $casts = [
        'value'       => 'integer',
        'max_discount'=> 'integer',
        'min_order'   => 'integer',
        'is_active'   => 'boolean',
        'starts_at'   => 'datetime',
        'expires_at'  => 'datetime',
    ];

    public function isValid(int $orderTotal = 0): bool
    {
        if (! $this->is_active) return false;
        if ($this->starts_at && now()->lt($this->starts_at)) return false;
        if ($this->expires_at && now()->gt($this->expires_at)) return false;
        if ($this->usage_limit && $this->used_count >= $this->usage_limit) return false;
        if ($orderTotal < $this->min_order) return false;
        return true;
    }

    public function calculateDiscount(int $subtotal): int
    {
        if ($this->type === 'percent') {
            $discount = (int) ($subtotal * $this->value / 100);
            if ($this->max_discount) {
                $discount = min($discount, $this->max_discount);
            }
            return $discount;
        }
        return min($this->value, $subtotal);
    }
}
