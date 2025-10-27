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
        Schema::table('users', function (Blueprint $table) {
            // Menambahkan kolom setelah kolom 'role'
            $table->string('npp')->unique()->nullable()->after('role');
            $table->enum('kantor', ['JMTO', 'JMTM', 'JMRB', 'RO2'])->nullable()->after('npp');
            $table->string('phone_number')->nullable()->after('kantor');
            $table->string('birth_place')->nullable()->after('phone_number');
            $table->date('birth_date')->nullable()->after('birth_place');
            $table->enum('gender', ['Laki-laki', 'Perempuan'])->nullable()->after('birth_date');
            $table->text('address')->nullable()->after('gender');
            $table->string('profile_photo_path', 2048)->nullable()->after('address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'npp',
                'kantor',
                'phone_number',
                'birth_place',
                'birth_date',
                'gender',
                'address',
                'profile_photo_path',
            ]);
        });
    }
};
