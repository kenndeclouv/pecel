<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'product_sku',
        'product_thumbnail',
        'unit_price',
        'quantity',
        'subtotal',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->product_thumbnail) {
            return asset('storage/' . $this->product_thumbnail);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->product_name) . '&background=4a9d5f&color=fff&size=60&bold=true';
    }
}
