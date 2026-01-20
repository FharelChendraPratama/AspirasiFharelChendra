<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InputAspirasi extends Model
{
    use HasFactory;

    // App\Models\InputAspirasi.php
protected $fillable = [
    'siswas_id',
    'kategoris_id',
    'tanggal',      // ✅ PASTIKAN INI ADA
    'lokasi',
    'kamera',
    'keterangan',
];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswas_id');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategoris_id');
    }
    public function aspirasi()
{
    return $this->hasOne(Aspirasi::class, 'input_aspirasis_id');
}

}
