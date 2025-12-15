<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinalReport extends Model
{
    protected $fillable = [
        'incident_id',
        'report_number',
        'title',
        'report_date',        // ✅ sama dengan kolom di DB
        'incident_type',
        'summary',
        'teknik_investigasi',
        'analisis_temuan',
        'tindakan_pemulihan',
        'rekomendasi',
        'investigator',
        'status',
        'pdf_path',
    ];

    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }
}
