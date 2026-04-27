<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id','menu_item_id','item_name','unit_price',
        'qty','subtotal','customization','status',
    ];

    protected $casts = [
        'unit_price'    => 'integer',
        'subtotal'      => 'integer',
        'customization' => 'array',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }

    public function customizationText(): string
    {
        if (empty($this->customization)) return '';
        return collect($this->customization)
            ->map(fn($v, $k) => "$k: $v")
            ->implode(', ');
    }
}
