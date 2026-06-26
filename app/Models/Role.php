<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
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
     * العلاقة: دور واحد يمكن أن يكون له عدة مستخدمين
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id');
    }
}
