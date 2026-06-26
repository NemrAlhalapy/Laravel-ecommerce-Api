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
        Schema::create('variant_sizes', function (Blueprint $table) {
            // FK مزدوج يشكّل معاً المفتاح الأساسي المركّب (Composite Primary Key)
            $table->foreignId('variant_id')
                ->constrained('products_variants')
                ->onDelete('cascade'); // حذف الـ variant يحذف معه كل تركيبات المقاسات التابعة له

            $table->foreignId('size_id')
                ->constrained('sizes')
                ->onDelete('restrict'); // يمنع حذف مقاس مستخدم فعلياً بأي تركيبة

            $table->unsignedInteger('stock_quantity')->default(0);
            $table->timestamps();
            $table->softDeletes();

            // المفتاح الأساسي المركّب: يضمن عدم تكرار نفس تركيبة (variant + size) مرتين
            $table->primary(['variant_id', 'size_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('variant_sizes');
    }
};
