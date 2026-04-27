<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'menu_category_id','name','slug','description','price',
        'image','is_available','is_featured','stock','prep_time',
        'calories','variants','tags','rating_avg','rating_count',
        'order_count','sort_order',
    ];

    protected $casts = [
        'price'        => 'integer',
        'is_available' => 'boolean',
        'is_featured'  => 'boolean',
        'variants'     => 'array',
        'tags'         => 'array',
        'rating_avg'   => 'float',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(MenuCategory::class, 'menu_category_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Format harga: "Rp 45.000"
    public function formattedPrice(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    // URL gambar — fallback ke placeholder jika belum ada foto
    public function imageUrl(): string
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        // Placeholder berwarna berdasarkan kategori
        return "https://ui-avatars.com/api/?name=" . urlencode($this->name)
             . "&size=400&background=f5e6d3&color=8b5e3c&bold=true&format=png";
    }

    // Apakah stok habis
    public function isOutOfStock(): bool
    {
        return $this->stock !== null && $this->stock <= 0;
    }

    // Rating bintang (1-5) ke string "4.5"
    public function formattedRating(): string
    {
        return number_format($this->rating_avg, 1);
    }

    // Scope: hanya item tersedia
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)->where(function ($q) {
            $q->whereNull('stock')->orWhere('stock', '>', 0);
        });
    }

    // Scope: item populer (featured atau banyak dipesan)
    public function scopePopular($query)
    {
        return $query->where('is_featured', true)->orWhere('order_count', '>', 10);
    }
}
