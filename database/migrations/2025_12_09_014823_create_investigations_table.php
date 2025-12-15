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
         Schema::create('investigations', function (Blueprint $table) {
            $table->id();

            // Relasi ke insiden
            $table->foreignId('incident_id')
                  ->constrained('incidents')
                  ->cascadeOnDelete();

            // Informasi dasar investigasi
            $table->string('title');
            $table->enum('priority', ['high', 'medium', 'low'])->default('medium');
            $table->enum('status', ['active', 'pending', 'completed'])->default('active');

            // Penanggung jawab
            $table->string('investigator')->nullable();

            // Informasi kasus
            $table->text('description')->nullable();
            $table->text('initial_evidence')->nullable();

            // Timeline pekerjaan
            $table->date('start_date')->nullable();
            $table->date('expected_end_date')->nullable();

            // Progress %
            $table->unsignedTinyInteger('progress')->default(0);

            $table->timestamps();
        });
    }

        public function down(): void
        {
            Schema::dropIfExists('investigations');
        }
};
