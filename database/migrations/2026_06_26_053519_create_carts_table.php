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
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            // FK: كل سلة تنتمي لمستخدم واحد، وكل مستخدم له سلة واحدة فقط (unique)
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->onDelete('cascade'); // حذف المستخدم يحذف سلته تلقائياً
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
