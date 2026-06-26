<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
    ];

    /**
     * العلاقة: كل سلة تنتمي إلى مستخدم واحد
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * العلاقة: سلة واحدة لها عدة أسطر (cart_items)
     */
    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class, 'cart_id');
    }

    /**
     * يحسب الإجمالي الكلي للسلة (سعر × كمية لكل سطر، مجموعة معاً)
     * يعتمد على price_at_add المخزّن وقت الإضافة، وليس السعر الحالي للمنتج
     */
    public function getTotalAttribute(): float
    {
        return $this->items->sum(function ($item) {
            return $item->price_at_add * $item->quantity;
        });
    }
}
