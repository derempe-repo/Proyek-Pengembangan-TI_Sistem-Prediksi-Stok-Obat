<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    use HasFactory;

    protected $table = 'obat';
    // Mengizinkan mass-assignment untuk keamanan data
    protected $fillable = ['nama_obat', 'stok_sekarang', 'satuan'];

    // Relasi: Satu obat memiliki banyak data penjualan
    public function penjualan()
    {
        return $this->hasMany(Penjualan::class);
    }
}
