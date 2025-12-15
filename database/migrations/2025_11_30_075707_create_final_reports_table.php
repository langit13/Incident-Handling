<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('final_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('incident_id')
                  ->constrained('incidents')
                  ->cascadeOnDelete();

            $table->text('summary');              // ringkasan kejadian
            $table->text('teknik_investigasi');   // teknik & tools
            $table->text('analisis_temuan');      // temuan forensik
            $table->text('tindakan_pemulihan');   // apa yang dilakukan
            $table->text('rekomendasi');          // saran ke user

            $table->string('pdf_path')->nullable(); // kalau nanti generate PDF

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('final_reports');
    }
};
