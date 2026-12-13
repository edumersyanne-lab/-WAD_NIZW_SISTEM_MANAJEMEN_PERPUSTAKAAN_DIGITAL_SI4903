<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    //
    use HasFactory;

    protected $table = 'ruangan';
    protected $primaryKey = 'id_ruangan';
    
    protected $fillable = [
        'gambar',
        'nama_ruangan',
        'kapasitas',
        'fasilitas',
        'lantai',
        'status',
    ];

    public function getRouteKeyName(): string
    {
        return 'id_ruangan';
    }

    public function peminjaman()
    {
        return $this->hasMany(PeminjamanRuangan::class, 'ruangan_id', 'id_ruangan');
    }
}
