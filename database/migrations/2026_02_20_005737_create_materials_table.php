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
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('name');           // Nama bahan (Es batu, Gula, Teh, Cup, Sedotan)
            $table->string('unit');           // Satuan (kg, liter, pcs, gram)
            $table->integer('stock');         // Stok saat ini
            $table->integer('min_stock');     // Stok minimum (alert)
            $table->integer('price_per_unit'); // Harga per satuan
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
