<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'short_description',
        'description',
        'price',
        'compare_at_price',
        'cost_price',
        'stock',
        'low_stock_threshold',
        'weight',
        'length',
        'width',
        'height',
        'thumbnail',
        'images',
        'status',
        'is_featured',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'compare_at_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'weight' => 'decimal:2',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'images' => 'array',
        'is_featured' => 'boolean',
        'stock' => 'integer',
        'low_stock_threshold' => 'integer',
    ];

    // ─── Auto slug ───────────────────────────────────────────────────────────

    protected static function booted(): void
    {
        static::creating(function (self $product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    // ─── Relationships ───────────────────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    // ─── Computed Attributes ─────────────────────────────────────────────────

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail ? asset('storage/' . $this->thumbnail) : null;
    }

    public function getImageUrlsAttribute(): array
    {
        if (empty($this->images))
            return [];
        return array_map(fn($path) => asset('storage/' . $path), $this->images);
    }

    public function getDiscountPercentAttribute(): ?int
    {
        if (!$this->compare_at_price || $this->compare_at_price <= $this->price)
            return null;
        return (int) round((($this->compare_at_price - $this->price) / $this->compare_at_price) * 100);
    }

    public function getMarginPercentAttribute(): ?float
    {
        if (!$this->cost_price || $this->price == 0)
            return null;
        return round((($this->price - $this->cost_price) / $this->price) * 100, 1);
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->stock <= $this->low_stock_threshold;
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
