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
            // role: mahasiswa / irt
            $table->enum('role', ['mahasiswa', 'irt'])
                  ->default('mahasiswa')
                  ->after('password');

            // tambahan profil (opsional)
            $table->string('nim', 50)->nullable()->after('name');
            $table->string('kontak', 50)->nullable()->after('nim');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'nim', 'kontak']);
        });
    }
};
