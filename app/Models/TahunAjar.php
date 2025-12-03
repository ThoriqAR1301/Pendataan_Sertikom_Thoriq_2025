<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TahunAjar extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_tahun_ajar',
        'nama_tahun_ajar',
    ];

    public function siswas(): HasMany
    {
        return $this->hasMany(Siswa::class);
    }

    public function kelasDetails(): HasMany
    {
        return $this->hasMany(KelasDetail::class);
    }
}