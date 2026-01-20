<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'nisn',
        'password',
        'kelas',
        'jurusan',
    ];

    protected $hidden = ['password'];
    
      public function user()
    {
        return $this->hasOne(User::class);
    }
    public function aspirasis()
    {
        return $this->hasMany(Aspirasi::class, 'siswas_id');
    }
}
