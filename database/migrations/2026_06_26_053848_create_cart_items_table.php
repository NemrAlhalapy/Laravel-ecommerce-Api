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
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('quantity');

            // السعر وقت الإضافة (Price Snapshot) - يحمي الزبون من تغيّر السعر لاحقاً
            $table->decimal('price_at_add', 10, 2);

            $table->timestamps();

            $table->foreignId('cart_id')
                ->constrained('carts')
                ->onDelete('cascade'); // حذف السلة يحذف كل أسطرها

            $table->foreignId('variant_id')
                ->constrained('products_variants')
                ->onDelete('cascade'); // حذف الـ variant يحذف أسطر السلة المرتبطة به

            // nullable: فقط للمنتجات التي تحتاج مقاس (ملابس)
            // الإكسسوارات (ساعات، نظارات) تترك هذا الحقل null
            $table->foreignId('size_id')
                ->nullable()
                ->constrained('sizes')
                ->onDelete('cascade');

            // قيد فريد مركّب: يمنع وجود سطرين بنفس (cart + variant + size)
            // هذا ما يجعل "زيادة الكمية" ممكنة بدل تكرار السطر
            $table->unique(['cart_id', 'variant_id', 'size_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
