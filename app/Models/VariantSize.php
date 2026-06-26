<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class VariantSize extends Model
{
    use SoftDeletes;

    /**
     * @var string
     */
    protected $table = 'variant_sizes';

    /**
     * بما إن المفتاح الأساسي هنا مركّب (composite)، لا يوجد عمود id تقليدي
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'variant_id',
        'size_id',
        'stock_quantity',
    ];

    /**
     * العلاقة: هذا الصف ينتمي إلى variant واحد
     */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    /**
     * العلاقة: هذا الصف ينتمي إلى مقاس واحد
     */
    public function size(): BelongsTo
    {
        return $this->belongsTo(Size::class, 'size_id');
    }
}
