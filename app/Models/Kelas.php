<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kelas',
        'level_kelas',
        'jurusan_id',
        'tahun_ajar_id',
    ];

    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function siswas(): HasMany
    {
        return $this->hasMany(Siswa::class);
    }
    
    public function tahunAjar(): BelongsTo
    {
        return $this->belongsTo(TahunAjar::class, 'tahun_ajar_id');
    }

    public function kelasDetails(): HasMany
    {
        return $this->hasMany(KelasDetail::class);
    }
}