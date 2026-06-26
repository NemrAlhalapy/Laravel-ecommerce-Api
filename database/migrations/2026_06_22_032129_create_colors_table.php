<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('colors', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // بدون unique() هنا مباشرة، سنستخدم composite unique بالأسفل
            $table->string('hex_color', 7); // مثال: #FFFFFF (7 أحرف بالضبط مع الـ #)
            $table->timestamps();
            $table->softDeletes();

            // قيد فريد مركّب: يضمن عدم تكرار الاسم فقط بين السجلات النشطة
            // (نفس الحل المطبق على categories لتجنب تصادم unique مع SoftDeletes)
            $table->unique(['name', 'deleted_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('colors');
    }
};
