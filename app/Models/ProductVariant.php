<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariant extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'products_variants';

    protected $fillable = [
        'name',
        'image_url',
        'description',
        'price',
        'stock_quantity',
        'product_id',
        'color_id',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function color(): BelongsTo
    {
        return $this->belongsTo(Color::class, 'color_id');
    }

    /**
     * العلاقة: variant واحد يمكن أن يرتبط بعدة مقاسات (اختياري — فقط لو المنتج يحتاج مقاسات)
     */
    public function sizes(): BelongsToMany
    {
        return $this->belongsToMany(
            Size::class,
            'variant_sizes',
            'variant_id',
            'size_id'
        )->withPivot('stock_quantity')->withTimestamps();
    }

    /**
     * يفحص: هل هذا الـ variant فعلياً يستخدم نظام المقاسات (لديه صفوف بـ variant_sizes)؟
     * مفيد لتحديد أي مصدر مخزون يجب الاعتماد عليه عند العرض.
     */
    public function hasSizes(): bool
    {
        return $this->sizes()->exists();
    }

    /**
     * يرجع المخزون الفعلي القابل للاعتماد عليه، حسب نوع المنتج:
     * - لو له مقاسات → إجمالي المخزون من variant_sizes (الأدق)
     * - لو بلا مقاسات → stock_quantity مباشرة (المصدر الوحيد)
     */
    public function getAvailableStockAttribute(): int
    {
        if ($this->hasSizes()) {
            return $this->sizes->sum('pivot.stock_quantity');
        }

        return $this->stock_quantity;
    }
}
