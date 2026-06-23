<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualan';
    protected $fillable = ['obat_id', 'tanggal', 'jumlah'];

    // Relasi: Penjualan ini milik obat tertentu
    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }
}