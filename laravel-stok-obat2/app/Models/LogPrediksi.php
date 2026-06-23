<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogPrediksi extends Model
{
    use HasFactory;

    protected $table = 'log_prediksi';

    protected $fillable = [
        'obat_id',
        'tanggal_prediksi',
        'periode_mulai',
        'periode_selesai',
        'total_prediksi'
    ];

    // TAMBAHKAN FUNGSI RELASI INI UNTUK MENGHUBUNGKAN LOG PREDIKSI DENGAN OBAT
    public function obat()
    {
        // LogPrediksi ini dimiliki oleh (belongsTo) sebuah Obat
        return $this->belongsTo(Obat::class, 'obat_id');
    }
}