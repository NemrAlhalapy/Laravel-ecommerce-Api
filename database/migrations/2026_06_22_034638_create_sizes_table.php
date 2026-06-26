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
        Schema::create('sizes', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // بدون unique() مباشرة، سنستخدم composite unique بالأسفل
            $table->unsignedInteger('display_order')->default(0); // لترتيب عرض المقاسات (S=1, M=2, L=3...)
            $table->timestamps();
            $table->softDeletes();

            // قيد فريد مركّب: يمنع تكرار الاسم فقط بين السجلات النشطة (نفس حل colors و categories)
            $table->unique(['name', 'deleted_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sizes');
    }
};
