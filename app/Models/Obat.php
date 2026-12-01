<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    use HasFactory;
    
    protected $table = 'obat';

    protected $fillable = [
        'nama_obat',
        'kategori',
        'stok',
        'satuan',
        'gambar'
    ];

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class, 'obat_id');
    }
}
