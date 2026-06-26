<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * الحقول المسموح تعبئتها بشكل جماعي (Mass Assignment)
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
    ];

    /**
     * العلاقة: فئة واحدة يمكن أن يكون لها عدة منتجات
     */
     public function products(): HasMany
     {
         return $this->hasMany(Product::class, 'category_id');
     }

    /**
     * العلاقة: فئة واحدة يمكن أن يكون لها عدة خصومات مرتبطة بها مباشرة
     * (راجع ملاحظتنا السابقة بخصوص تصميم جدول discounts)
     */
    // public function discounts(): HasMany
    // {
    //     return $this->hasMany(Discount::class, 'categories_id');
    // }
}
