<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');     // Pastikan 'name' (bukan 'nama')
            $table->string('category'); // Pastikan 'category' (bukan 'kategori')
            $table->decimal('price', 12, 2); // Pastikan 'price' (bukan 'harga')
            $table->integer('stock');   // Pastikan 'stock' (bukan 'stok')
            $table->string('image')->nullable(); // Pastikan 'image' (bukan 'foto')
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};