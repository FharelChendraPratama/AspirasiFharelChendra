<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'status',
        'input_aspirasis_id',
        'siswas_id',
        'kategoris_id',
        'feedback',
    ];

    public function inputAspirasi()
    {
        return $this->belongsTo(InputAspirasi::class, 'input_aspirasis_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswas_id');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategoris_id');
    }

    // Accessor untuk badge color berdasarkan status
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'Menunggu' => 'badge-warning',
            'Proses' => 'badge-info',
            'Selesai' => 'badge-success',
            default => 'badge-secondary',
        };
    }

    // Accessor untuk icon berdasarkan status
    public function getStatusIconAttribute()
    {
        return match($this->status) {
            'Menunggu' => 'fas fa-clock',
            'Proses' => 'fas fa-spinner',
            'Selesai' => 'fas fa-check-circle',
            default => 'fas fa-question-circle',
        };
    }
}
