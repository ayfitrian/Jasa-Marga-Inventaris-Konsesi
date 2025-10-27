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
        Schema::create('maintenance_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('activity_name');
            $table->foreignId('inventory_id')->nullable()->constrained('inventories');
            $table->enum('frequency', ['Harian', 'Mingguan', 'Bulanan', 'Triwulanan', 'Tahunan']);
            $table->date('start_date');
            $table->foreignId('person_in_charge_id')->constrained('users');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_schedules');
    }
};
