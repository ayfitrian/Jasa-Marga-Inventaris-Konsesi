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
        Schema::create('surveys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventory_id')->constrained('inventories')->onDelete('cascade');
            $table->foreignId('reporter_id')->constrained('users')->onDelete('cascade');
            $table->date('report_date');
            $table->enum('report_type', ['Perbaikan', 'Penggantian', 'Perlu Cek', 'Saran']);
            $table->text('description');
            $table->string('attachment_path')->nullable();
            $table->enum('priority', ['Mendesak', 'Sedang', 'Rendah']);
            $table->enum('status', ['Baru', 'Diterima', 'Dalam Proses', 'Ditangguhkan', 'Selesai'])->default('Baru');
            $table->text('action_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surveys');
    }
};
