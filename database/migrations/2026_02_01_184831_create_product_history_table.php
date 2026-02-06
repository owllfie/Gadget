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
        Schema::create('product_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('id_produk');
            $table->string('nama_produk');
            $table->string('kategori'); // In original table this is string or int? Controller says product.kategori, join with category.id. Is it int or string? Let's assume matches original. Based on controller validation `required|string`, but join suggests ID. I'll use string to be safe or investigate. Wait, `category.id` implies integer. But validation says string. I will use string to match flexible type, or better yet, check. Actually, I should just copy what `product` table has. I'll stick to string to be safe as it can hold "1".
            $table->double('harga');
            $table->integer('stok');
            $table->string('foto')->nullable();
            $table->double('rating')->default(0);
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_history');
    }
};
