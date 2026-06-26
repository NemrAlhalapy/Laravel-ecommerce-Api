<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * هذا السيدر يحتوي بيانات أساسية (Core Data) لازمة لعمل النظام.
     * يجب تشغيله في كل بيئة: التطوير، الاختبار، والإنتاج (Production).
     * بدونه، register() بالكامل سيفشل لأنه يعتمد على وجود دور customer.
     */
    public function run(): void
    {
        // استخدام firstOrCreate يمنع تكرار الإدخال لو شغّلت السيدر أكثر من مرة بالغلط
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'customer']);
    }
}
