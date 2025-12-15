<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();

            // pelapor (mahasiswa)
            $table->foreignId('reported_by')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // disimpan juga identitas pelapor untuk audit
            $table->string('nama_mahasiswa');
            $table->string('nim', 50);
            $table->string('email_diretas');

            $table->string('kategori')->default('Peretasan Akun Email');
            $table->text('kronologi');
            $table->dateTime('waktu_kejadian');

            // severity diisi IRT
            $table->enum('severity', ['low', 'medium', 'high'])->nullable();

            // workflow status
            $table->enum('status', ['submitted', 'investigating', 'recovered', 'closed'])
                  ->default('submitted');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};
