<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Color extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * الحقول المسموح تعبئتها بشكل جماعي (Mass Assignment)
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'hex_color',
    ];

    /**
     * العلاقة: لون واحد يمكن أن يرتبط بعدة متغيرات منتج (product variants)
     */
     public function variants(): HasMany
     {
         return $this->hasMany(ProductVariant::class, 'color_id');
     }
}
