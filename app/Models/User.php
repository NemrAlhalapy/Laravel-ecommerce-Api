<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // ← الاستيراد المفقود

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes; // ← أضفنا HasApiTokens هنا

    /**
     * الحقول المسموح تعبئتها بشكل جماعي (Mass Assignment)
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'number_phone',
        'age',
        'role_id',
    ];

    /**
     * الحقول التي يجب إخفاؤها عند تحويل الموديل لمصفوفة/JSON
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * تحويل أنواع الحقول تلقائياً
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * العلاقة: كل مستخدم ينتمي إلى دور واحد
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * العلاقة: كل مستخدم له سلة واحدة فقط
     */
    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class, 'user_id');
    }
}
