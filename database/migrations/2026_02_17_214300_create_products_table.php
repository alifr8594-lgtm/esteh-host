<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');           // Nama produk (Es Teh Manis, Es Teh Tawar)
            $table->string('category');       // Kategori (teh, kopi, sirup)
            $table->text('description')->nullable();
            $table->integer('price');         // Harga
            $table->integer('stock');         // Stok
            $table->string('variant')->nullable(); // Varian (123, 123, dll)
            $table->string('image')->nullable();   // Foto produk
            $table->timestamps();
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
