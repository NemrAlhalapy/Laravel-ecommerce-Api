<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * الحقول المسموح تعبئتها بشكل جماعي (Mass Assignment)
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'category_id',
    ];

    /**
     * العلاقة: كل منتج (تصنيف فرعي) ينتمي إلى فئة واحدة
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * العلاقة: منتج واحد (تصنيف فرعي) له عدة متغيرات (variants)
     * هذي الـ variants هي من تحمل البيانات الفعلية: الاسم، السعر، الصورة
     */
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class, 'product_id');
    }

    /**
     * العلاقة: منتج واحد يمكن أن يرتبط به عدة خصومات
     */
    // public function discounts(): HasMany
    // {
    //     return $this->hasMany(Discount::class, 'product_id');
    // }
}
