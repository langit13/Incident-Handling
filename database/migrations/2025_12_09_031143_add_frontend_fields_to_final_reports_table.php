<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('final_reports', function (Blueprint $table) {
            // Nomor laporan seperti RPT-2024-001
            $table->string('report_number')
                  ->after('id')
                  ->unique();

            // Judul laporan akhir
            $table->string('title')
                  ->after('report_number');

            // Tanggal laporan / tanggal kejadian
            $table->date('report_date')
                  ->nullable()
                  ->after('title');

            // Jenis insiden (bisa diisi manual atau diambil dari tabel incidents)
            $table->string('incident_type')
                  ->nullable()
                  ->after('report_date');

            // Nama investigator
            $table->string('investigator')
                  ->nullable()
                  ->after('incident_type');

            // Status laporan: Complete / Draft / In Review
            $table->string('status')
                  ->default('Complete')
                  ->after('investigator');
        });
    }

    public function down(): void
    {
        Schema::table('final_reports', function (Blueprint $table) {
            $table->dropColumn([
                'report_number',
                'title',
                'report_date',
                'incident_type',
                'investigator',
                'status',
            ]);
        });
    }
};
