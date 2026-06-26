<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. السيدر الأساسي (لازم دوماً) - بدون هذا، التسجيل في الموقع لا يعمل
        $this->call(RoleSeeder::class);

        // 2. سيدر تجريبي (للتطوير فقط) - يمكنك التعليق عليه عند النشر للإنتاج
        $this->call(AdminUserSeeder::class);
    }
}
