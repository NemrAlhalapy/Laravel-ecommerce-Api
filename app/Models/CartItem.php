<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'variant_id',
        'size_id',
        'quantity',
        'price_at_add',
    ];

    protected function casts(): array
    {
        return [
            'price_at_add' => 'decimal:2',
        ];
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class, 'cart_id');
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    /**
     * العلاقة اختيارية: قد لا يكون لهذا السطر مقاس (إكسسوارات)
     */
    public function size(): BelongsTo
    {
        return $this->belongsTo(Size::class, 'size_id');
    }

    /**
     * يحسب السعر الإجمالي لهذا السطر (سعر الوحدة × الكمية)
     */
    public function getSubtotalAttribute(): float
    {
        return $this->price_at_add * $this->quantity;
    }
}
