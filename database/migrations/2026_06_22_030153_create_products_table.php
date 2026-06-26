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
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // اسم التصنيف الفرعي/الحاوية التنظيمية (مثال: "Jeans")
            // وليس اسم تصميم محدد — هذا موجود فقط بـ products_variants
            $table->string('name');

            // وصف عام لفكرة المنتج، يُستخدم بصفحة الكتالوج قبل اختيار variant محدد
            $table->text('description')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // FK: كل منتج (تصنيف فرعي) ينتمي إلى فئة واحدة
            $table->foreignId('category_id')
                ->constrained('categories')
                ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
