<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Size extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * الحقول المسموح تعبئتها بشكل جماعي (Mass Assignment)
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'display_order',
    ];

    /**
     * العلاقة: مقاس واحد يمكن أن يرتبط بعدة متغيرات منتج (عبر جدول variant_sizes الوسيط)
     * withPivot('stock_quantity') يسمح بالوصول لكمية المخزون الخاصة بكل تركيبة
     */
     public function variants(): BelongsToMany
     {
         return $this->belongsToMany(
             ProductVariant::class,
             'variant_sizes',
             'size_id',
             'variant_id'
         )->withPivot('stock_quantity')->withTimestamps();
     }
}
