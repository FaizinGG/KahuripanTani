<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $fillable = [
        'product_id',
        'quantity',
        'reserved_quantity',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'reserved_quantity' => 'integer',
    ];

    // Relasi
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Metode
    public function getAvailableQuantity()
    {
        return $this->quantity - $this->reserved_quantity;
    }
}
