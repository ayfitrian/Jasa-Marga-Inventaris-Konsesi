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
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->string('inventory_code')->unique();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('specific_location');
            $table->date('purchase_date');
            $table->enum('condition', ['Baik', 'Cukup Baik', 'Perlu Perbaikan', 'Rusak', 'Tidak Layak Pakai']);
            $table->text('description')->nullable();
            $table->string('photo_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
