<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Incident extends Model
{
    protected $fillable = [
        'reported_by',
        'nama_mahasiswa',
        'nim',
        'email_diretas',
        'kategori',
        'kronologi',
        'waktu_kejadian',
        'severity',
        'status',
    ];

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function evidences(): HasMany
    {
        return $this->hasMany(Evidence::class);
    }

    public function investigation()
    {
        return $this->hasOne(Investigation::class);
    }
    public function finalreport()
    {
        return $this->hasOne(FinalReport::class);
    }

    public function workspace(Incident $incident)
    {
        return view('irt.workspace', compact('incident'));
    }
}
