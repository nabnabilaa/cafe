<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Table extends Model
{
    protected $fillable = ['number','capacity','status','qr_code','location','is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function sessions(): HasMany
    {
        return $this->hasMany(TableSession::class);
    }

    public function activeSession()
    {
        return $this->hasOne(TableSession::class)->whereNull('closed_at')->latest();
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    // Label warna untuk UI
    public function statusColor(): string
    {
        return match($this->status) {
            'available' => 'green',
            'occupied'  => 'red',
            'reserved'  => 'yellow',
            'dirty'     => 'gray',
            default     => 'gray',
        };
    }
}
