<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Investigation extends Model
{
    use HasFactory;

    protected $table = 'investigations';

    protected $fillable = [
        'incident_id',
        'title',
        'priority',          // high | medium | low
        'status',            // active | pending | completed
        'investigator',
        'description',
        'initial_evidence',
        'start_date',
        'expected_end_date',
        'progress',
    ];

    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }
}
