<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'order_number',
        'status',
        'total_amount',
        'shipping_address',
        'notes',
        'payment_status',
        'payment_method',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'total_amount' => 'decimal:2',
    ];

    // ─── Auto-generate order number ─────────────────────────────────────────
    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->order_number)) {
                $order->order_number = static::generateOrderNumber();
            }
        });
    }

    public static function generateOrderNumber(): string
    {
        do {
            $number = 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        } while (static::where('order_number', $number)->exists());

        return $number;
    }

    // ─── Relationships ────────────────────────────────────────────────────────
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['pending', 'confirmed', 'processing', 'shipped']);
    }

    public function scopeCompleted($query)
    {
        return $query->whereIn('status', ['delivered', 'cancelled']);
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────
    public static function statusList(): array
    {
        return [
            'pending' => ['label' => 'Menunggu', 'color' => 'warning'],
            'confirmed' => ['label' => 'Dikonfirmasi', 'color' => 'info'],
            'processing' => ['label' => 'Diproses', 'color' => 'primary'],
            'shipped' => ['label' => 'Dikirim', 'color' => 'secondary'],
            'delivered' => ['label' => 'Selesai', 'color' => 'success'],
            'cancelled' => ['label' => 'Dibatalkan', 'color' => 'danger'],
        ];
    }

    public function statusLabel(): string
    {
        return static::statusList()[$this->status]['label'] ?? $this->status;
    }

    public function statusColor(): string
    {
        return static::statusList()[$this->status]['color'] ?? 'secondary';
    }

    public static function paymentStatusList(): array
    {
        return [
            'unpaid' => ['label' => 'Belum Dibayar', 'color' => 'danger'],
            'paid' => ['label' => 'Lunas', 'color' => 'success'],
            'refunded' => ['label' => 'Direfund', 'color' => 'warning'],
        ];
    }

    public function paymentStatusLabel(): string
    {
        return static::paymentStatusList()[$this->payment_status]['label'] ?? $this->payment_status;
    }

    public function paymentStatusColor(): string
    {
        return static::paymentStatusList()[$this->payment_status]['color'] ?? 'secondary';
    }

    public function getTotalItemsCountAttribute(): int
    {
        return $this->items->sum('quantity');
    }

    public function isActive(): bool
    {
        return in_array($this->status, ['pending', 'confirmed', 'processing', 'shipped']);
    }
}
