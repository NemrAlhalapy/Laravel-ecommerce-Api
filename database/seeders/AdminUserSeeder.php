<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * هذا السيدر ينشئ حساب أدمن تجريبي للتطوير والاختبار فقط.
     * في بيئة الإنتاج الحقيقية (Production)، يفضّل عدم تشغيل هذا السيدر
     * بل إنشاء الأدمن الأول يدوياً عبر Tinker بكلمة مرور قوية وفريدة،
     * أو عبر سكربت إنشاء يُشغّل مرة واحدة بشكل آمن.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->first();

        User::firstOrCreate(
            ['email' => 'admin@store.com'], // شرط البحث لمنع التكرار
            [
                'name' => 'Admin User',
                'password' => 'Admin@12345', // يُشفّر تلقائياً بفضل الـ Cast
                'number_phone' => '0599000001',
                'age' => 30,
                'role_id' => $adminRole->id,
            ]
        );
    }
}
