<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuCategory extends Model
{
    protected $fillable = ['name','slug','icon','image','sort_order','is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function items(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'menu_category_id');
    }

    public function availableItems(): HasMany
    {
        return $this->hasMany(MenuItem::class, 'menu_category_id')
                    ->where('is_available', true)
                    ->orderBy('sort_order');
    }
}
