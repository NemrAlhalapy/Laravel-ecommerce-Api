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
        Schema::create('products_variants', function (Blueprint $table) {
            $table->id();

            // إلزامية بالكامل: هذي القيم الحقيقية المعروضة للزبون دوماً
            // (مثال زارا: كل تصميم جينز له اسمه وسعره وصورته المستقلة)
            $table->string('name');
            $table->string('image_url')->nullable(); // الصورة فقط ممكن تتأخر لو أضيف المنتج قبل رفع الصور
            $table->text('description')->nullable(); // الوصف اختياري، ليس كل variant يحتاج وصف خاص
            $table->decimal('price', 10, 2);

            $table->unsignedInteger('stock_quantity')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->foreignId('product_id')
                ->constrained('products')
                ->onDelete('cascade');

            $table->foreignId('color_id')
                ->constrained('colors')
                ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products_variants');
    }
};
